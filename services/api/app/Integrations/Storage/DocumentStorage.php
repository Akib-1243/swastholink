<?php

declare(strict_types=1);

namespace App\Integrations\Storage;

use DomainException;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Filesystem\AwsS3V3Adapter;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use LogicException;
use RuntimeException;

/** Internal transport only. DocumentManagement owns access, version IDs and retention. */
final class DocumentStorage
{
    public const int MAX_BYTES = 10 * 1024 * 1024;

    public function write(string $operationId, string $bytes): void
    {
        $this->checkOperation($operationId);
        $mime = $this->validateContent($bytes);
        $digest = hash('sha256', $bytes);
        // Replays use the recorded disk even after a deployment changes the default.
        $existing = DB::table('private_object_writes')->where('id', $operationId)->first();
        if ($existing) {
            $this->replay($operationId, $existing, $digest);

            return;
        }
        $disk = config('filesystems.documents');
        if (! in_array($disk, ['local', 'r2'], true)) {
            throw new LogicException('Unsupported private disk.');
        }
        $store = $this->disk($disk);
        $key = 'versions/'.Str::uuid();
        $created = DB::table('private_object_writes')->insertOrIgnore([
            'id' => $operationId, 'disk' => $disk, 'object_key' => $key,
            'mime' => $mime, 'size' => strlen($bytes), 'sha256' => $digest,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        if ($created !== 1) {
            $existing = DB::table('private_object_writes')->where('id', $operationId)->first();
            $this->replay($operationId, $existing, $digest);

            return;
        }

        // R2 does not implement S3 object ACLs; Flysystem's put adds an ACL.
        // Use the locked AWS SDK client for R2 writes without ACL headers.
        if ($disk === 'r2') {
            if (! $store instanceof AwsS3V3Adapter) {
                throw new LogicException('Invalid R2 storage adapter.');
            }
            $store->getClient()->putObject(R2Settings::putArguments(
                config('filesystems.disks.r2.bucket'), $key, $bytes, $mime,
            ));
        } elseif (! $store->put($key, $bytes, ['visibility' => 'private', 'ContentType' => $mime])) {
            throw new RuntimeException('Document write pending reconciliation.');
        }
        $this->reconcile($operationId);
    }

    public function reconcile(string $operationId): void
    {
        $this->checkOperation($operationId);
        $row = DB::table('private_object_writes')->where('id', $operationId)->firstOrFail();
        if ($row->finalized_at === null) {
            $this->verifiedBytes($row);
            DB::table('private_object_writes')->where('id', $operationId)
                ->whereNull('finalized_at')->update(['finalized_at' => now(), 'updated_at' => now()]);
        }
    }

    public function read(string $operationId): string
    {
        $this->checkOperation($operationId);
        $row = DB::table('private_object_writes')->where('id', $operationId)
            ->whereNotNull('finalized_at')->firstOrFail();

        return $this->verifiedBytes($row);
    }

    private function replay(string $operationId, ?object $existing, string $digest): void
    {
        if (! $existing || ! hash_equals($existing->sha256, $digest)) {
            throw new DomainException('Conflicting document version.');
        }
        // Never overwrite after an uncertain outcome.
        if ($existing->finalized_at === null) {
            $this->reconcile($operationId);
        }
    }

    private function checkOperation(string $id): void
    {
        if (! Str::isUuid($id) || DB::transactionLevel() !== 0) {
            throw new LogicException('Private storage requires an independent operation UUID outside a transaction.');
        }
    }

    private function disk(string $name): Filesystem
    {
        if ($name === 'r2') {
            R2Settings::validate(config('filesystems.disks.r2', []));
        } elseif ($name === 'supabase') {
            $config = config('filesystems.disks.supabase');
            if (! preg_match('#\Ahttps://[a-z0-9.-]+/storage/v1/s3/?\z#i', (string) $config['endpoint'])
                || ! $config['key'] || ! $config['secret'] || ! $config['region']) {
                throw new LogicException('Private storage is not configured.');
            }
        } elseif ($name !== 'local') {
            throw new LogicException('Unsupported private disk.');
        }

        return Storage::disk($name);
    }

    private function verifiedBytes(object $row): string
    {
        $stream = $this->disk($row->disk)->readStream($row->object_key);
        if (! is_resource($stream)) {
            throw new RuntimeException('Document unavailable.');
        }
        try {
            $data = stream_get_contents($stream, self::MAX_BYTES + 1);
            if ($data === false || strlen($data) !== $row->size ||
                ! hash_equals($row->sha256, hash('sha256', $data))) {
                throw new RuntimeException('Document integrity check failed.');
            }

            return $data;
        } finally {
            fclose($stream);
        }
    }

    private function validateContent(string $bytes): string
    {
        if ($bytes === '' || strlen($bytes) > self::MAX_BYTES) {
            throw new InvalidArgumentException('Invalid document size.');
        }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($bytes);
        if ($mime === 'application/pdf' && str_starts_with($bytes, '%PDF-') && str_ends_with(rtrim($bytes), '%%EOF')) {
            return $mime;
        }
        if (in_array($mime, ['image/png', 'image/jpeg'], true)) {
            $size = @getimagesizefromstring($bytes);
            if ($size && $size[0] > 0 && $size[1] > 0 && $size[0] * $size[1] <= 20_000_000 && $size['mime'] === $mime) {
                return $mime;
            }
        }
        throw new InvalidArgumentException('Unsupported document content.');
    }
}
