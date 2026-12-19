<?php

declare(strict_types=1);

namespace App\Modules\Platform\Organizations\Actions;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Authorization\Services\ContextualAccessService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Enums\MembershipStatus;
use App\Modules\Platform\Memberships\Models\Membership;
use App\Modules\Platform\Memberships\Services\InvitationService;
use App\Modules\Platform\Organizations\Events\OrganizationOwnershipTransferred;
use App\Modules\Platform\Organizations\Exceptions\OrganizationOwnershipException;
use App\Modules\Platform\Organizations\Models\Organization;
use Illuminate\Http\Request;

/**
 * Hand every workspace the actor owns in an organization to another member.
 *
 * The previous owner stays as an ordinary member. Runs inside the request's
 * transaction, so an organization is never left without an owner.
 */
final class TransferOrganizationOwnership
{
    public function __construct(private ContextualAccessService $contextual, private AuditService $audit) {}

    public function handle(Request $request, Organization $organization, string $newOwnerId, string $reason): void
    {
        /** @var User $actor */
        $actor = $request->user();
        $owned = Membership::query()->eligible()->where('user_id', $actor->id)
            ->whereHas('workspace', fn ($q) => $q->where('organization_id', $organization->id))
            ->whereHas('roles', fn ($q) => $q->where('code', 'workspace_owner'))->lockForUpdate()->get();
        abort_if($owned->isEmpty(), 403);
        $heir = User::query()->lockForUpdate()->find($newOwnerId);
        $isMember = $heir !== null && Membership::query()->eligible()->where('user_id', $heir->id)
            ->whereHas('workspace', fn ($q) => $q->where('organization_id', $organization->id))->exists();
        if (! $isMember || $heir->id === $actor->id) {
            throw new OrganizationOwnershipException('Choose another active member of this organization.');
        }
        $roles = Role::query()->whereIn('code', ['workspace_owner', 'workspace_member'])->pluck('id', 'code');

        foreach ($owned as $membership) {
            $workspace = $membership->workspace_id;
            $next = Membership::query()->firstOrNew(['workspace_id' => $workspace, 'user_id' => $heir->id]);
            if ($next->exists && $next->status !== MembershipStatus::Active->value) {
                throw new OrganizationOwnershipException('The new owner is suspended or removed in one of the workspaces.');
            }
            if (! $next->exists) {
                $next->fill(['status' => MembershipStatus::Active->value, 'joined_at' => now()])->save();
                $this->audit->record($request, 'membership.create', 'membership', $next->id, workspaceId: $workspace, roleCode: 'workspace_owner');
            }
            $next->roles()->syncWithoutDetaching([$roles['workspace_owner']]);
            $membership->roles()->sync([$roles['workspace_member']]);
            InvitationService::cancel($workspace, $actor->id);
            $this->contextual->withdraw($actor->id, $workspace, $actor->id);
            $this->audit->record($request, 'role.grant', 'user', (string) $heir->id, workspaceId: $workspace, reasonCode: $reason, roleCode: 'workspace_owner');
            $this->audit->record($request, 'role.revoke', 'user', (string) $actor->id, workspaceId: $workspace, reasonCode: $reason, roleCode: 'workspace_owner');
            $this->audit->record($request, 'organization.transfer', 'organization', $organization->id, workspaceId: $workspace, reasonCode: $reason);
        }
        OrganizationOwnershipTransferred::dispatch($organization, $actor, $heir);
    }
}
