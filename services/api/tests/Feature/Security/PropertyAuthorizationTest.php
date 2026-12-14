<?php

declare(strict_types=1);

namespace Tests\Feature\Security;

use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class PropertyAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_cannot_change_authority_or_return_password_fields(): void
    {
        $user = User::factory()->unverified()->create();
        $this->actingAs($user)->patchJson('/api/v1/auth/profile', [
            'name' => 'Synthetic', 'status' => 'closed', 'session_epoch' => 99, 'email_verified_at' => now()->toISOString(),
        ])->assertOk()->assertJsonPath('identity.name', 'Synthetic')
            ->assertJsonPath('identity.emailVerified', false)->assertJsonMissingPath('identity.password');
        $this->assertDatabaseHas('users', ['id' => $user->id, 'status' => 'active', 'session_epoch' => 1, 'email_verified_at' => null]);
    }
}
