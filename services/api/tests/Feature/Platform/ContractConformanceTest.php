<?php

declare(strict_types=1);

namespace Tests\Feature\Platform;

use App\Modules\Platform\Identity\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Contract conformance for the live Platform routes.
 *
 * These assertions mirror `packages/contracts/src/types/account.ts` and the
 * adapter in `packages/auth/src/server/get-session.ts`. If the backend response
 * shape changes, the frontend adapter silently stops matching, so the shape is
 * pinned here.
 */
final class ContractConformanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_session_response_matches_the_account_session_contract(): void
    {
        $this->actingAs(User::factory()->create(['email' => 'contract@example.test']), 'web');

        $response = $this->getJson('/api/v1/auth/session')->assertOk();

        $response->assertJsonStructure([
            'sessionId',
            'identity' => ['id', 'name', 'email', 'emailVerified', 'status'],
            'participations',
            'memberships',
            'capabilities',
            'expiresAt',
        ]);

        $this->assertIsString($response->json('sessionId'));
        $this->assertIsString($response->json('identity.id'));
        $this->assertIsBool($response->json('identity.emailVerified'));
        $this->assertIsArray($response->json('participations'));
        $this->assertIsArray($response->json('memberships'));
        $this->assertIsArray($response->json('capabilities'));
    }

    public function test_session_response_omits_the_legacy_grants_field(): void
    {
        $this->actingAs(User::factory()->create(), 'web');

        $response = $this->getJson('/api/v1/auth/session')->assertOk();

        $this->assertArrayNotHasKey('grants', $response->json());
        $this->assertArrayNotHasKey('grants', $response->json('identity'));
    }

    public function test_session_expires_at_is_an_iso8601_utc_timestamp(): void
    {
        $this->actingAs(User::factory()->create(), 'web');

        $expiresAt = (string) $this->getJson('/api/v1/auth/session')->json('expiresAt');

        $this->assertMatchesRegularExpression(
            '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(\.\d+)?Z$/',
            $expiresAt,
        );
        $this->assertNotFalse(strtotime($expiresAt));
    }

    public function test_capability_entries_use_the_declared_scope_union(): void
    {
        $this->actingAs(User::factory()->create(), 'web');

        $capabilities = $this->getJson('/api/v1/authorization/capabilities')
            ->assertOk()
            ->json();

        $this->assertIsArray($capabilities);

        foreach ($capabilities as $capability) {
            $this->assertArrayHasKey('code', $capability);
            $this->assertArrayHasKey('scope', $capability);
            $this->assertContains($capability['scope'], ['platform', 'workspace']);

            if ($capability['scope'] === 'workspace') {
                $this->assertArrayHasKey('workspaceId', $capability);
            }
        }
    }

    public function test_identity_response_matches_the_account_identity_contract(): void
    {
        $this->actingAs(User::factory()->create(['name' => 'Contract User']), 'web');

        $this->getJson('/api/v1/identity/me')
            ->assertOk()
            ->assertJsonStructure(['id', 'name', 'email', 'emailVerified', 'status'])
            ->assertJsonPath('name', 'Contract User');
    }

    public function test_session_listing_matches_the_account_session_summary_contract(): void
    {
        $this->actingAs(User::factory()->create(), 'web');

        $sessions = $this->getJson('/api/v1/auth/sessions')->assertOk()->json();

        $this->assertIsArray($sessions);
        $this->assertNotEmpty($sessions);

        foreach ($sessions as $session) {
            $this->assertArrayHasKey('revocationHandle', $session);
            $this->assertArrayHasKey('deviceLabel', $session);
            $this->assertArrayHasKey('lastActiveAt', $session);
            $this->assertArrayHasKey('isCurrent', $session);
            $this->assertIsBool($session['isCurrent']);
        }
    }

    public function test_paginated_responses_use_the_offset_envelope(): void
    {
        $this->actingAs(User::factory()->create(), 'web');

        $this->getJson('/api/v1/memberships')
            ->assertOk()
            ->assertJsonStructure([
                'data',
                'meta' => ['page', 'perPage', 'total'],
            ]);
    }

    public function test_pagination_page_size_is_capped_at_the_contract_maximum(): void
    {
        $this->actingAs(User::factory()->create(), 'web');

        $this->getJson('/api/v1/memberships?perPage=1000')
            ->assertOk()
            ->assertJsonPath('meta.perPage', 100);
    }
}
