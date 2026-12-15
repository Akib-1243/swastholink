<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Services;

use App\Modules\Platform\Authorization\Actions\GrantPermission;
use App\Modules\Platform\Authorization\Actions\RevokePermission;
use App\Modules\Platform\Authorization\Exceptions\AccessScopeViolationException;
use App\Modules\Platform\Authorization\Exceptions\InvalidRoleAssignmentException;
use App\Modules\Platform\Authorization\Models\Capability;
use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Authorization\Resources\PermissionResource;
use App\Modules\Platform\Authorization\Resources\RoleResource;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Which permissions each role includes.
 *
 * The web application's database account cannot change these, so changes are
 * made from the console only. Never cache decisions about a person here.
 */
final class PermissionService
{
    public const string CACHE_KEY = 'authorization.catalogue';

    /** Changing these could lock everyone out or take patients' own access away. */
    private const array FIXED_ROLES = ['platform_admin', 'workspace_owner', 'patient_self'];

    public function __construct(private GrantPermission $grant, private RevokePermission $revoke) {}

    /**
     * @return array{roles: list<array<string, mixed>>, permissions: list<array<string, mixed>>}
     */
    public function catalogue(): array
    {
        return Cache::remember(self::CACHE_KEY, now()->addMinutes(5), static fn (): array => [
            'roles' => RoleResource::collection(Role::query()->with('capabilities')->orderBy('scope')->orderBy('code')->get())->resolve(),
            'permissions' => PermissionResource::collection(Capability::query()->orderBy('code')->get())->resolve(),
        ]);
    }

    public function change(string $roleCode, string $capabilityCode, bool $grant): void
    {
        DB::transaction(function () use ($roleCode, $capabilityCode, $grant): void {
            AuthorityLock::acquire(true);
            $role = Role::query()->where('code', $roleCode)->firstOrFail();
            $capability = Capability::query()->where('code', $capabilityCode)->firstOrFail();
            if (in_array($role->code, self::FIXED_ROLES, true)) {
                throw new InvalidRoleAssignmentException('The permissions of this role are fixed.');
            }
            // A permission keeps the scope of the roles that already use it.
            if (! $capability->roles()->where('scope', $role->scope)->exists()) {
                throw new AccessScopeViolationException;
            }
            if ($role->capabilities()->whereKey($capability->id)->exists() === $grant) {
                throw new InvalidRoleAssignmentException($grant ? 'The role already has this permission.' : 'The role does not have this permission.');
            }
            if ($grant) {
                $this->grant->handle($role, $capability);
            } else {
                if ($capability->roles()->count() === 1) {
                    throw new InvalidRoleAssignmentException('At least one role must keep this permission.');
                }
                $this->revoke->handle($role, $capability);
            }
        });
    }
}
