<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Services;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Models\Membership;

final class CapabilityResolver
{
    /**
     * @return list<array{code: string, scope: string, workspaceId?: string}>
     */
    public function forUser(User $user): array
    {
        $resolved = [];
        $seen = [];

        $user->loadMissing([
            'roles.capabilities',
            'memberships' => fn ($query) => $query->where('status', 'active')->with('roles.capabilities'),
        ]);

        foreach ($user->roles as $role) {
            foreach ($role->capabilities as $capability) {
                $key = "platform:{$capability->code}";
                if (! isset($seen[$key])) {
                    $seen[$key] = true;
                    $resolved[] = [
                        'code' => $capability->code,
                        'scope' => 'platform',
                    ];
                }
            }
        }

        foreach ($user->memberships as $membership) {
            foreach ($membership->roles as $role) {
                foreach ($role->capabilities as $capability) {
                    $key = "workspace:{$membership->workspace_id}:{$capability->code}";
                    if (! isset($seen[$key])) {
                        $seen[$key] = true;
                        $resolved[] = [
                            'code' => $capability->code,
                            'scope' => 'workspace',
                            'workspaceId' => $membership->workspace_id,
                        ];
                    }
                }
            }
        }

        return $resolved;
    }

    /**
     * @return list<array{code: string, scope: string, workspaceId: string}>
     */
    public function forWorkspace(User $user, string $workspaceId): array
    {
        $membership = Membership::query()
            ->where('user_id', $user->id)
            ->where('workspace_id', $workspaceId)
            ->where('status', 'active')
            ->with('roles.capabilities')
            ->first();

        if (! $membership instanceof Membership) {
            return [];
        }

        $resolved = [];
        $seen = [];

        foreach ($membership->roles as $role) {
            foreach ($role->capabilities as $capability) {
                if (! isset($seen[$capability->code])) {
                    $seen[$capability->code] = true;
                    $resolved[] = [
                        'code' => $capability->code,
                        'scope' => 'workspace',
                        'workspaceId' => $workspaceId,
                    ];
                }
            }
        }

        return $resolved;
    }

    public function hasPlatformCapability(User $user, string $capabilityCode): bool
    {
        foreach ($this->forUser($user) as $cap) {
            if ($cap['scope'] === 'platform' && $cap['code'] === $capabilityCode) {
                return true;
            }
        }

        return false;
    }

    public function hasWorkspaceCapability(User $user, string $workspaceId, string $capabilityCode): bool
    {
        foreach ($this->forWorkspace($user, $workspaceId) as $cap) {
            if ($cap['code'] === $capabilityCode) {
                return true;
            }
        }

        return false;
    }
}
