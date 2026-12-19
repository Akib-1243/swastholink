<?php

declare(strict_types=1);

namespace Tests\Feature\AccessControl;

use App\Modules\Platform\Authorization\Services\RoleService;
use App\Modules\Platform\Identity\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\LocalDemoAccountSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

final class LocalDemoAccountSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_local_demo_account_is_seeded_idempotently_with_all_three_roles(): void
    {
        $this->setEnvironment('local');
        config([
            'app.local_demo_account.enabled' => true,
            'app.local_demo_account.email' => 'admin@example.test',
            'app.local_demo_account.password' => 'synthetic-local-password',
            'app.local_demo_account.profession_code' => 'physician',
            'app.local_demo_account.workspace_name' => 'Local Demo Workspace',
        ]);

        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $user = User::query()->where('email', 'admin@example.test')->firstOrFail();
        $membership = $user->memberships()->firstOrFail();

        $this->assertTrue(Hash::check('synthetic-local-password', $user->password));
        $this->assertTrue($user->hasVerifiedEmail());
        $this->assertTrue($user->roles()->where('code', 'platform_admin')->exists());
        $this->assertTrue($user->roles()->where('code', 'patient_self')->exists());
        $this->assertSame('Local Demo Patient', $user->patient()->value('display_name'));
        $this->assertSame('physician', $user->professional()->value('profession_code'));
        $this->assertSame('Local Demo Workspace', $membership->workspace()->value('name'));
        $this->assertTrue($membership->roles()->where('code', 'clinician')->exists());
        $this->assertTrue($membership->roles()->where('code', 'workspace_owner')->exists());
        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('patients', 1);
        $this->assertDatabaseCount('professionals', 1);
        $this->assertDatabaseCount('workspaces', 1);
        $this->assertDatabaseCount('memberships', 1);
    }

    public function test_local_demo_account_is_not_seeded_when_opt_in_is_disabled(): void
    {
        $this->setEnvironment('local');
        config([
            'app.local_demo_account.enabled' => false,
        ]);

        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_local_demo_account_seeder_refuses_non_local_environments(): void
    {
        $this->setEnvironment('production');
        config([
            'app.local_demo_account.enabled' => true,
        ]);

        $this->expectException(RuntimeException::class);
        (new LocalDemoAccountSeeder)->run(app(RoleService::class));
    }

    private function setEnvironment(string $environment): void
    {
        $this->app->instance('env', $environment);
        config(['app.env' => $environment]);
    }
}
