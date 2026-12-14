<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Services;

use App\Modules\Platform\Authorization\Models\Capability;
use App\Modules\Platform\Authorization\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class RoleService
{
    /**
     * Create or update a role and synchronise its capability set.
     *
     * @param  list<string>  $capabilityCodes
     */
    public function sync(string $code, string $name, string $scope, array $capabilityCodes): Role
    {
        $role = Role::query()->firstOrNew(['code' => $code]);
        $role->name = $name;
        $role->scope = $scope;

        if (! $role->exists) {
            $role->id = (string) Str::uuid();
        }

        $role->save();

        $capabilityIds = [];
        foreach (array_values(array_unique($capabilityCodes)) as $capabilityCode) {
            $capability = Capability::query()->firstOrCreate(
                ['code' => $capabilityCode],
                ['description' => $capabilityCode],
            );

            $capabilityIds[] = $capability->id;
        }

        $role->capabilities()->sync($capabilityIds);

        return $role->refresh();
    }

    /**
     * @return list<string>
     */
    public function capabilityCodesFor(Role $role): array
    {
        return $role->capabilities()->pluck('code')->values()->all();
    }

    /**
     * Grant a role to a user at platform scope.
     */
    public function assignToUser(int $userId, string $roleCode): void
    {
        $role = Role::query()->where('code', $roleCode)->first();
        if (! $role instanceof Role) {
            return;
        }

        DB::table('user_roles')->insertOrIgnore([
            'user_id' => $userId,
            'role_id' => $role->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Revoke a platform role from a user.
     */
    public function revokeFromUser(int $userId, string $roleCode): int
    {
        $role = Role::query()->where('code', $roleCode)->first();
        if (! $role instanceof Role) {
            return 0;
        }

        return DB::table('user_roles')
            ->where('user_id', $userId)
            ->where('role_id', $role->id)
            ->delete();
    }
}
