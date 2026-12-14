<?php

declare(strict_types=1);

namespace Tests\Feature\Storage;

use App\Integrations\Storage\DocumentStorage;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use LogicException;
use PHPUnit\Framework\Attributes\TestWith;
use RuntimeException;
use Tests\TestCase;

final class DocumentStorageTest extends TestCase
{
    use DatabaseMigrations;

    private const string PDF = "%PDF-1.7\nsynthetic\n%%EOF";

    protected function setUp(): void
    {
        parent::setUp();
        config(['filesystems.documents' => 'local']);
        Storage::fake('local');
    }

    public function test_replays_do_not_overwrite_an_immutable_version(): void
    {
        $id = (string) Str::uuid();
        $storage = new DocumentStorage;
        $storage->write($id, self::PDF);
        $storage->write($id, self::PDF);
        $this->assertSame(self::PDF, $storage->read($id));
        $this->assertDatabaseCount('private_object_writes', 1);
        $this->assertCount(1, Storage::disk('local')->allFiles());
        $this->expectException(LogicException::class);
        $storage->write($id, "%PDF-1.7\nother\n%%EOF");
    }

    public function test_replay_keeps_recorded_disk_after_default_changes(): void
    {
        $id = (string) Str::uuid();
        $storage = new DocumentStorage;
        $storage->write($id, self::PDF);
        DB::table('private_object_writes')->where('id', $id)->update(['finalized_at' => null]);
        config(['filesystems.documents' => 'r2', 'filesystems.disks.r2.endpoint' => null]);
        $storage->write($id, self::PDF);
        $this->assertSame(self::PDF, $storage->read($id));
        $this->assertDatabaseHas('private_object_writes', ['id' => $id, 'disk' => 'local']);
    }

    public function test_legacy_disk_cannot_receive_new_objects(): void
    {
        config(['filesystems.documents' => 'supabase']);
        $this->expectException(LogicException::class);
        (new DocumentStorage)->write((string) Str::uuid(), self::PDF);
    }

    public function test_interrupted_finalization_only_recovers_verified_bytes(): void
    {
        $id = (string) Str::uuid();
        $storage = new DocumentStorage;
        $storage->write($id, self::PDF);
        $writes = DB::table('private_object_writes')->where('id', $id);
        $writes->update(['finalized_at' => null]);
        $storage->reconcile($id);
        $this->assertSame(self::PDF, $storage->read($id));
        Storage::disk('local')->put($writes->value('object_key'), str_replace('synthetic', 'corrupted', self::PDF));
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('integrity check failed');
        $storage->read($id);
    }

    #[TestWith([''])]
    #[TestWith(['<script>'])]
    #[TestWith(['%PDF-1.4'])]
    public function test_denies_invalid_documents(string $content): void
    {
        $this->expectException(InvalidArgumentException::class);
        (new DocumentStorage)->write((string) Str::uuid(), $content);
    }

    public function test_rejects_oversized_content_before_writing(): void
    {
        $this->expectException(InvalidArgumentException::class);
        (new DocumentStorage)->write((string) Str::uuid(), str_repeat('a', 10485761));
    }

    public function test_denies_public_disks(): void
    {
        config(['filesystems.documents' => 'public']);
        $this->expectException(LogicException::class);
        (new DocumentStorage)->write((string) Str::uuid(), self::PDF);
    }

    #[TestWith(['http://aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa.r2.cloudflarestorage.com', 'private-bucket'])]
    #[TestWith(['https://example.com', 'private-bucket'])]
    #[TestWith(['https://aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa.r2.cloudflarestorage.com/other', 'private-bucket'])]
    #[TestWith(['https://aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa.r2.cloudflarestorage.com', ''])]
    public function test_rejects_invalid_r2_configuration(string $endpoint, string $bucket): void
    {
        config([
            'filesystems.documents' => 'r2',
            'filesystems.disks.r2.endpoint' => $endpoint,
            'filesystems.disks.r2.bucket' => $bucket,
            'filesystems.disks.r2.key' => 'synthetic-key',
            'filesystems.disks.r2.secret' => 'synthetic-secret',
        ]);
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('Private R2 storage is not configured.');
        (new DocumentStorage)->write((string) Str::uuid(), self::PDF);
    }

    public function test_forbids_io_in_database_transactions(): void
    {
        $this->expectException(LogicException::class);
        DB::transaction(fn () => (new DocumentStorage)->write((string) Str::uuid(), self::PDF));
    }
}
