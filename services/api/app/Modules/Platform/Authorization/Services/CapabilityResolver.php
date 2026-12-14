<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Services;

use App\Modules\Platform\Authorization\Contracts\CredentialStatusReader;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Models\Membership;

final class CapabilityResolver
{
    public function __construct(
        private readonly CredentialStatusReader $credentials,
    ) {}

    /**
     * @return list<array{code: string, scope: string, workspaceId?: string}>
     */
    public function forUser(User $user): array
    {
        $resolved = [];
        $seen = [];

        $user->load([
            'roles.capabilities',
            'memberships' => fn ($query) => $query->where('status', 'active')->with(['roles.capabilities', 'workspace']),
        ]);

        $hasVerifiedCredential = $this->credentials->hasVerifiedProfessionalCredential($user->id);

        foreach ($user->roles as $role) {
            if ($role->scope !== 'platform') {
                continue;
            }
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
            if ($membership->workspace?->status !== 'active') {
                continue;
            }
            $isPersonalPractice = $membership->workspace->organization_id === null
                && $membership->workspace->owner_user_id === $user->id;

            foreach ($membership->roles as $role) {
                if ($role->scope !== 'workspace') {
                    continue;
                }
                foreach ($role->capabilities as $capability) {
                    if ($isPersonalPractice && $capability->code === 'provider.enter' && ! $hasVerifiedCredential) {
                        continue;
                    }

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
            ->with(['roles.capabilities', 'workspace'])
            ->first();

        if (! $membership instanceof Membership || $membership->workspace?->status !== 'active') {
            return [];
        }

        $hasVerifiedCredential = $this->credentials->hasVerifiedProfessionalCredential($user->id);
        $isPersonalPractice = $membership->workspace->organization_id === null
            && $membership->workspace->owner_user_id === $user->id;

        $resolved = [];
        $seen = [];

        foreach ($membership->roles as $role) {
            if ($role->scope !== 'workspace') {
                continue;
            }
            foreach ($role->capabilities as $capability) {
                if ($isPersonalPractice && $capability->code === 'provider.enter' && ! $hasVerifiedCredential) {
                    continue;
                }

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
