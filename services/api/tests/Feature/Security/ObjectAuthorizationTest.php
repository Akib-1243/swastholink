<?php

declare(strict_types=1);

namespace Tests\Feature\Security;

use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

final class ObjectAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_confirmation_does_not_allow_revoking_another_accounts_session(): void
    {
        config(['session.driver' => 'database']);
        $owner = User::factory()->create();
        $handle = (string) Str::uuid();
        DB::table('sessions')->insert(['user_id' => $owner->id, 'id' => Str::random(40), 'payload' => 'synthetic', 'last_activity' => time(), 'revocation_handle' => $handle]);
        $this->actingAs(User::factory()->create())->withSession(['auth.password_confirmed_at' => now()->timestamp])
            ->deleteJson('/api/v1/auth/sessions/'.$handle)->assertNotFound();
        $this->assertDatabaseHas('sessions', ['user_id' => $owner->id, 'revocation_handle' => $handle]);
    }
}
