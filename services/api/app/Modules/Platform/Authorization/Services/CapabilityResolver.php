<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Services;

use App\Modules\Platform\Authorization\Contracts\CredentialStatusReader;
use App\Modules\Platform\Identity\Models\User;

final class CapabilityResolver
{
    public function __construct(
        private readonly CredentialStatusReader $credentials,
        private readonly ContextualAccessService $contextual,
    ) {}

    /**
     * @return list<array{code: string, scope: string, workspaceId?: string}>
     */
    public function forUser(User $user): array
    {
        if (! User::query()->whereKey($user->id)->where('status', 'active')->whereNotNull('email_verified_at')->exists()) {
            return [];
        }
        $resolved = [];
        $seen = [];

        $user->load([
            'roles.capabilities',
            'memberships' => fn ($query) => $query->eligible()->with(['roles.capabilities', 'workspace']),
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

        $temporary = $this->contextual->activeFor($user->id);
        foreach ($user->memberships as $membership) {
            if ($membership->workspace?->status !== 'active') {
                continue;
            }

            foreach ($membership->roles as $role) {
                if ($role->scope !== 'workspace') {
                    continue;
                }
                foreach ($role->capabilities as $capability) {
                    if ($capability->code === 'provider.enter' && ! $hasVerifiedCredential) {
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
            foreach ($temporary[$membership->workspace_id] ?? [] as $code) {
                $key = "workspace:{$membership->workspace_id}:{$code}";
                if (! isset($seen[$key])) {
                    $seen[$key] = true;
                    $resolved[] = ['code' => $code, 'scope' => 'workspace', 'workspaceId' => $membership->workspace_id];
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
        return array_values(array_filter($this->forUser($user),
            static fn (array $item): bool => ($item['workspaceId'] ?? null) === $workspaceId));
    }

    /**
     * The workspaces in which the user holds a capability.
     *
     * @return list<string>
     */
    public function workspaceIdsWith(User $user, string $capabilityCode): array
    {
        $ids = [];
        foreach ($this->forUser($user) as $capability) {
            if ($capability['code'] === $capabilityCode && isset($capability['workspaceId'])) {
                $ids[] = $capability['workspaceId'];
            }
        }

        return $ids;
    }

    public function hasPlatformCapability(User $user, string $capabilityCode): bool
    {
        return User::query()->whereKey($user->id)->where('status', 'active')->whereNotNull('email_verified_at')
            ->whereHas('roles', fn ($roles) => $roles->where('scope', 'platform')
                ->whereHas('capabilities', fn ($caps) => $caps->where('code', $capabilityCode)))->exists();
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
