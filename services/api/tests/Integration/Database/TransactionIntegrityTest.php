<?php

declare(strict_types=1);

namespace Tests\Integration\Database;

use App\Modules\Platform\Identity\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class TransactionIntegrityTest extends TestCase
{
    use RefreshDatabase;

    public function test_failed_validation_releases_the_idempotency_key_for_corrected_input(): void
    {
        $this->seed(RoleSeeder::class);
        $this->actingAs(User::factory()->create())->withHeader('Idempotency-Key', 'synthetic-retry');
        $this->postJson('/api/v1/onboarding/patient', [])->assertUnprocessable();
        $this->assertDatabaseCount('idempotency_keys', 0);
        $this->assertDatabaseCount('patients', 0);
        $this->postJson('/api/v1/onboarding/patient', ['displayName' => 'Synthetic'])->assertCreated();
        $this->assertDatabaseCount('patients', 1);
        $this->assertDatabaseCount('idempotency_keys', 1);
    }
}
