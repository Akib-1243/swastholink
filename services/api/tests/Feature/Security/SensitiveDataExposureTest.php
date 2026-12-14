<?php

declare(strict_types=1);

namespace Tests\Feature\Security;

use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class SensitiveDataExposureTest extends TestCase
{
    use RefreshDatabase;

    public function test_session_and_identity_payloads_never_expose_password_or_raw_session_secret(): void
    {
        $user = User::factory()->create(['email' => 'safe@example.test']);
        $this->actingAs($user, 'web');

        $sessionRes = $this->getJson('/api/v1/auth/session')->assertOk();
        $rawBody = (string) $sessionRes->getContent();

        $this->assertStringNotContainsString('password', $rawBody);
        $this->assertStringNotContainsString('remember_token', $rawBody);
        $this->assertStringNotContainsString(session()->getId(), $rawBody);

        $meRes = $this->getJson('/api/v1/identity/me')->assertOk();
        $this->assertArrayNotHasKey('password', $meRes->json());
        $this->assertArrayNotHasKey('remember_token', $meRes->json());
    }
}
