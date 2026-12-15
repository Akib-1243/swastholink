<?php

declare(strict_types=1);

namespace App\Modules\Platform\Memberships\Actions;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Memberships\Events\OrganizationMemberRemoved;
use App\Modules\Platform\Memberships\Models\Membership;
use App\Modules\Platform\Memberships\Services\MembershipAccess;
use Illuminate\Http\Request;

/**
 * End a membership, either removed by a manager or left by the member.
 */
final class RemoveOrganizationMember
{
    public function __construct(private MembershipAccess $access, private AuditService $audit) {}

    public function handle(Request $request, Membership $member, string $reason, bool $leaving): void
    {
        $this->access->withdraw($member, 'revoked');
        if ($leaving) {
            $this->audit->record($request, 'membership.leave', 'membership', $member->id, workspaceId: $member->workspace_id, reasonCode: $reason);
        } else {
            $this->audit->record($request, 'membership.revoke', 'membership', $member->id, workspaceId: $member->workspace_id, reasonCode: $reason);
        }
        OrganizationMemberRemoved::dispatch($member, $request->user()->id);
    }
}
