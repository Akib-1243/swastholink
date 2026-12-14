<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
        ]);

        $demoUser = User::query()->firstOrCreate(
            ['email' => 'demo@example.test'],
            [
                'name' => 'Demo User',
                'password' => 'DemoPassword123!',
                'email_verified_at' => now(),
                'status' => 'active',
            ],
        );

        $reviewer = User::query()->firstOrCreate(
            ['email' => 'reviewer@example.test'],
            [
                'name' => 'Synthetic Reviewer',
                'password' => 'ReviewerPass123!',
                'email_verified_at' => now(),
                'status' => 'active',
            ],
        );

        $adminRole = Role::query()->where('code', 'platform_admin')->first();
        if ($adminRole !== null) {
            $reviewer->roles()->syncWithoutDetaching([$adminRole->id]);
        }

        unset($demoUser);
    }
}
