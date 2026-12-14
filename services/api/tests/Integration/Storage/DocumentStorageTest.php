<?php

declare(strict_types=1);

namespace Tests\Integration\Storage;

use App\Integrations\Storage\DocumentStorage;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use League\Flysystem\UnableToReadFile;
use Tests\TestCase;

final class DocumentStorageTest extends TestCase
{
    use DatabaseMigrations;

    public function test_missing_pending_object_is_not_recreated_or_reported_as_successful_on_retry(): void
    {
        config(['filesystems.documents' => 'local']);
        $disk = Storage::fake('local', ['throw' => true]);
        $id = (string) Str::uuid();
        $payload = "%PDF-1.4\nfixture\n%%EOF";
        $store = new DocumentStorage;
        $store->write($id, $payload);
        $writes = DB::table('private_object_writes')->where('id', $id);
        $writes->update(['finalized_at' => null]);
        $key = $writes->value('object_key');
        $disk->delete($key);
        try {
            $store->write($id, $payload);
            $this->fail('An uncertain write was treated as complete.');
        } catch (UnableToReadFile) {
            $this->assertDatabaseHas('private_object_writes', ['id' => $id, 'finalized_at' => null]);
            $disk->assertMissing($key);
        }
    }
}
