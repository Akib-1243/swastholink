<?php

declare(strict_types=1);

namespace Tests\Feature\Security;

use App\Modules\Platform\Identity\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class IdempotencyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_replaying_same_idempotency_key_and_payload_returns_cached_response_without_duplication(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $key = 'enroll-org-'.uniqid();
        $payload = [
            'name' => 'Dhaka Diagnostic Center',
            'slug' => 'dhaka-diagnostic-center',
            'organizationType' => 'diagnostic_center',
        ];

        $first = $this->actingAs($user)
            ->withHeaders(['Idempotency-Key' => $key])
            ->postJson('/api/v1/onboarding/organization', $payload);

        $first->assertStatus(201);
        $firstOrgId = $first->json('organization.id');

        $second = $this->actingAs($user)
            ->withHeaders(['Idempotency-Key' => $key])
            ->postJson('/api/v1/onboarding/organization', $payload);

        $second->assertStatus(201)
            ->assertHeader('X-Idempotency-Replayed', 'true')
            ->assertJsonPath('organization.id', $firstOrgId);

        $this->assertSame(1, DB::table('organizations')->count());
    }

    public function test_reusing_idempotency_key_with_different_payload_returns_conflict(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $key = 'enroll-org-conflict-'.uniqid();

        $this->actingAs($user)
            ->withHeaders(['Idempotency-Key' => $key])
            ->postJson('/api/v1/onboarding/organization', [
                'name' => 'Clinic Alpha',
                'slug' => 'clinic-alpha',
                'organizationType' => 'clinic',
            ])
            ->assertStatus(201);

        $this->actingAs($user)
            ->withHeaders(['Idempotency-Key' => $key])
            ->postJson('/api/v1/onboarding/organization', [
                'name' => 'Clinic Beta',
                'slug' => 'clinic-beta',
                'organizationType' => 'clinic',
            ])
            ->assertStatus(409);
    }

    public function test_malformed_idempotency_key_returns_400(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($user)
            ->withHeaders(['Idempotency-Key' => str_repeat('a', 140)])
            ->postJson('/api/v1/onboarding/patient', ['date_of_birth' => '1995-05-10'])
            ->assertStatus(400);
    }
}
