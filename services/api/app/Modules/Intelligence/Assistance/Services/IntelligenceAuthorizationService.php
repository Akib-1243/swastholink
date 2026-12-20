<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Services;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/** Answers whether a person may manage intelligence for the platform or a workspace. */
final class IntelligenceAuthorizationService
{
    public function __construct(private CapabilityResolver $capabilities) {}

    public function managesPlatform(User $user): bool
    {
        return $this->capabilities->hasPlatformCapability($user, 'ai.manage');
    }

    public function managesWorkspace(User $user, string $workspaceId): bool
    {
        return $this->capabilities->hasWorkspaceCapability($user, $workspaceId, 'workspace.manage');
    }

    public function canManage(User $user, ?string $workspaceId): bool
    {
        return $workspaceId === null ? $this->managesPlatform($user) : $this->managesWorkspace($user, $workspaceId);
    }

    public function assertCanManage(User $user, ?string $workspaceId): void
    {
        abort_unless($this->canManage($user, $workspaceId), 403, 'You may not manage intelligence for this scope.');
    }
}
