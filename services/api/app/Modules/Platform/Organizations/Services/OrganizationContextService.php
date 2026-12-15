<?php

declare(strict_types=1);

namespace App\Modules\Platform\Organizations\Services;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Models\Membership;
use App\Modules\Platform\Organizations\Contracts\OrganizationReader;
use App\Modules\Platform\Organizations\Models\Organization;
use App\Modules\Platform\Workspaces\Models\Workspace;

/**
 * Resolves the organization/workspace context a request acts within.
 *
 * Every scoped domain module resolves its tenant through this service so that
 * tenant isolation is decided in exactly one place.
 */
final class OrganizationContextService implements OrganizationReader
{
    /**
     * The active membership of a user within a workspace, if any.
     */
    public function membershipFor(User $user, string $workspaceId): ?Membership
    {
        return Membership::query()
            ->where('user_id', $user->id)
            ->where('workspace_id', $workspaceId)
            ->eligible()
            ->with(['roles', 'workspace.organization'])
            ->first();
    }

    /**
     * The workspace a request is acting within, if the user is an active member.
     */
    public function workspaceFor(User $user, string $workspaceId): ?Workspace
    {
        $membership = $this->membershipFor($user, $workspaceId);

        return $membership?->workspace;
    }

    /**
     * The organization that owns a workspace, if the workspace belongs to one.
     */
    public function organizationFor(User $user, string $workspaceId): ?Organization
    {
        return $this->workspaceFor($user, $workspaceId)?->organization;
    }

    /**
     * Every organization the user is an active member of.
     *
     * @return list<Organization>
     */
    public function organizationsFor(User $user): array
    {
        return Organization::query()
            ->whereHas('workspaces.memberships', fn ($query) => $query
                ->where('user_id', $user->id)
                ->eligible())
            ->orderBy('name')
            ->orderBy('id')
            ->get()
            ->all();
    }

    /**
     * Resolve the context or abort with a 404 so that the existence of a
     * foreign workspace is never disclosed.
     */
    public function workspaceOrFail(User $user, string $workspaceId): Workspace
    {
        $workspace = $this->workspaceFor($user, $workspaceId);

        if (! $workspace instanceof Workspace) {
            abort(404, 'Workspace not found.');
        }

        return $workspace;
    }
}
