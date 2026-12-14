<?php

declare(strict_types=1);

namespace Tests\Feature\Audit;

use App\Modules\Platform\Audit\Models\AuditEvent;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

final class AuditIntegrityTest extends TestCase
{
    use RefreshDatabase;

    public function test_failed_audit_rolls_back_the_mutation_and_idempotency_key(): void
    {
        $actor = User::factory()->create();
        AuditEvent::creating(static function (): never {
            throw new RuntimeException('sensitive diagnostic');
        });

        $this->actingAs($actor)->withHeader('Idempotency-Key', 'audit-failure')
            ->postJson('/api/v1/onboarding/patient', ['displayName' => 'Synthetic Patient'])
            ->assertInternalServerError()->assertDontSee('sensitive diagnostic');

        $this->assertDatabaseCount('patients', 0);
        $this->assertDatabaseCount('audit_events', 0);
        $this->assertDatabaseCount('idempotency_keys', 0);
    }
}
