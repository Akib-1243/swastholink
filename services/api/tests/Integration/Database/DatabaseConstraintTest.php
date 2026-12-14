<?php

declare(strict_types=1);

namespace Tests\Integration\Database;

use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class DatabaseConstraintTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_rejects_a_duplicate_public_revocation_handle(): void
    {
        $user = User::factory()->create();
        $sessions = app('db')->table('sessions');
        $payload = ['user_id' => $user->id, 'payload' => 'synthetic', 'last_activity' => time(), 'revocation_handle' => fake()->uuid()];
        $sessions->insert(['id' => 'first'] + $payload);
        $this->expectException(UniqueConstraintViolationException::class);
        $sessions->insert(['id' => 'second'] + $payload);
    }
}
