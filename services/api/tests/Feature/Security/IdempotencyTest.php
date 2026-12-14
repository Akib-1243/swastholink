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
        $firstOrgId = $first->json('id');
        $this->assertIsString($firstOrgId);

        $second = $this->actingAs($user)
            ->withHeaders(['Idempotency-Key' => $key])
            ->postJson('/api/v1/onboarding/organization', $payload);

        $second->assertStatus(201)
            ->assertHeader('X-Idempotency-Replayed', 'true')
            ->assertJsonPath('id', $firstOrgId);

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

    public function test_replay_does_not_disclose_a_workspace_after_revocation(): void
    {
        $user = User::factory()->create();
        $payload = ['name' => 'Example', 'slug' => 'example', 'organizationType' => 'clinic'];
        $this->actingAs($user)->withHeader('Idempotency-Key', 'one')
            ->postJson('/api/v1/onboarding/organization', $payload)->assertCreated();
        DB::table('memberships')->where('user_id', $user->id)->update(['status' => 'revoked']);

        $this->postJson('/api/v1/onboarding/organization', array_reverse($payload, true))
            ->assertForbidden()->assertJsonMissingPath('workspaceId');
        $this->assertDatabaseCount('organizations', 1);
    }

    public function test_expired_key_can_be_reserved_for_a_new_action(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->withHeader('Idempotency-Key', 'expired')
            ->postJson('/api/v1/onboarding/organization', [
                'name' => 'Example', 'slug' => 'example', 'organizationType' => 'clinic',
            ])->assertCreated();
        $this->travel(25)->hours();
        $this->postJson('/api/v1/onboarding/organization', [
            'name' => 'Another Clinic', 'slug' => 'another-clinic', 'organizationType' => 'clinic',
        ])->assertCreated();
        $this->assertDatabaseCount('organizations', 2);
        $this->assertDatabaseCount('idempotency_keys', 1);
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
