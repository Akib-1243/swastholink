<?php

declare(strict_types=1);

namespace Tests\Integration\Database;

use App\Modules\Platform\Identity\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

final class ConcurrentTransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_uncommitted_idempotency_reservation_blocks_competing_writer_until_rollback(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            $this->markTestSkipped('Requires PostgreSQL with independent connections.');
        }

        $this->assertSame('5s', DB::scalar('SHOW statement_timeout'));
        $this->assertSame('1s', DB::scalar('SHOW lock_timeout'));
        $this->seed(RoleSeeder::class);
        $actor = User::factory()->create();
        $path = 'api/v1/onboarding/patient';
        $key = (string) Str::uuid();
        $payload = ['displayName' => 'Synthetic Patient'];

        config(['database.connections.competing' => config('database.connections.pgsql')]);
        $writer = DB::connection('competing');
        $writer->beginTransaction();
        try {
            $writer->table('idempotency_keys')->insert([
                'id' => (string) Str::uuid(),
                'actor_id' => $actor->id,
                'method' => 'POST',
                'path' => $path,
                'idempotency_key' => $key,
                'expires_at' => now()->addDay(),
                'status_code' => 0,
                'payload_hash' => hash('sha256', 'synthetic'),
                'response_body' => '',
            ]);
            $this->actingAs($actor)->withHeader('Idempotency-Key', $key)
                ->postJson('/'.$path, $payload)->assertConflict()->assertJsonMissingPath('detail');
            $this->assertDatabaseCount('patients', 0);
        } finally {
            $writer->rollBack();
            DB::purge('competing');
        }
        $this->postJson('/'.$path, $payload)->assertCreated();
        $this->assertDatabaseCount('patients', 1);
        $this->assertDatabaseCount('idempotency_keys', 1);
    }
}
