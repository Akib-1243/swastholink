<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Authorization\Services\RoleService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

final class LocalDemoAccountSeeder extends Seeder
{
    public function run(RoleService $roles): void
    {
        if (! app()->environment('local')) {
            throw new RuntimeException('The local demo account seeder only runs in APP_ENV=local.');
        }

        if (! config('app.local_demo_account.enabled')) {
            $this->command?->info('Local demo account seeding is disabled. Set LOCAL_DEMO_ACCOUNT_SEED_ENABLED=true in services/api/.env to enable it.');

            return;
        }

        $email = Str::lower(trim((string) config('app.local_demo_account.email')));
        $password = config('app.local_demo_account.password');
        $professionCode = (string) config('app.local_demo_account.profession_code');
        $workspaceName = trim((string) config('app.local_demo_account.workspace_name'));

        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || ! is_string($password) || $password === '') {
            throw new RuntimeException('Set LOCAL_DEMO_ACCOUNT_EMAIL and LOCAL_DEMO_ACCOUNT_PASSWORD in the local API environment.');
        }

        if (! in_array($professionCode, Professional::PROFESSIONS, true)) {
            throw new RuntimeException('LOCAL_DEMO_ACCOUNT_PROFESSION is not a supported profession code.');
        }

        if ($workspaceName === '') {
            throw new RuntimeException('LOCAL_DEMO_WORKSPACE_NAME must not be empty.');
        }

        DB::transaction(function () use ($email, $password, $professionCode, $workspaceName, $roles): void {
            $user = User::query()
                ->whereRaw('LOWER(email) = ?', [$email])
                ->lockForUpdate()
                ->first();

            if ($user === null) {
                $user = User::query()->create([
                    'name' => 'Local Demo Account',
                    'email' => $email,
                    'password' => $password,
                ]);
                $user->forceFill(['email_verified_at' => now()])->save();
            }

            if ($user->status !== 'active' || ! $user->hasVerifiedEmail()) {
                throw new RuntimeException('The local demo account must be active and have a verified email.');
            }

            if (! $user->roles()->where('roles.code', 'platform_admin')->exists()) {
                $roles->bootstrapAdministrator($email);
            }

            $patientRole = Role::query()
                ->where('code', 'patient_self')
                ->where('scope', 'platform')
                ->firstOrFail();
            $user->roles()->syncWithoutDetaching([$patientRole->id]);
            $user->patient()->firstOrCreate([], ['display_name' => 'Local Demo Patient']);

            $professionName = Str::headline(str_replace('_', ' ', $professionCode));
            $professional = $user->professional()->firstOrCreate([], [
                'profession_code' => $professionCode,
                'public_name' => 'Local Demo '.$professionName,
                'slug' => Str::slug('local-demo-'.$user->id),
            ]);

            if ($professional->profession_code !== $professionCode) {
                throw new RuntimeException('The existing local demo professional profile has a different profession.');
            }

            $workspace = $user->ownedWorkspaces()->orderBy('created_at')->first();
            if ($workspace === null) {
                $workspace = $user->ownedWorkspaces()->create([
                    'name' => $workspaceName,
                    'status' => 'active',
                    'workspace_type' => 'clinic',
                ]);
            }

            if ($workspace->status !== 'active') {
                throw new RuntimeException('The local demo workspace must be active.');
            }

            $membership = $workspace->memberships()->firstOrCreate(
                ['user_id' => $user->id],
                ['status' => 'active', 'joined_at' => now()],
            );

            if ($membership->status !== 'active') {
                throw new RuntimeException('The local demo workspace membership must be active.');
            }

            $workspaceRoleIds = Role::query()
                ->where('scope', 'workspace')
                ->whereIn('code', ['workspace_owner', 'clinician'])
                ->pluck('id');

            if ($workspaceRoleIds->count() !== 2) {
                throw new RuntimeException('The local demo workspace roles have not been seeded.');
            }

            $membership->roles()->syncWithoutDetaching($workspaceRoleIds->all());
        });

        $this->command?->info('Local demo account seeded with administrator, patient, and clinician access.');
    }
}
