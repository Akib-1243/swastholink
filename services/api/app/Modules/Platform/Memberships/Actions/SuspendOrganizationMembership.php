<?php

declare(strict_types=1);

namespace App\Modules\Platform\Memberships\Actions;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Memberships\Events\OrganizationMembershipSuspended;
use App\Modules\Platform\Memberships\Models\Membership;
use App\Modules\Platform\Memberships\Services\MembershipAccess;
use Illuminate\Http\Request;

/**
 * Pause a membership. Roles are removed and must be granted again after reactivation.
 */
final class SuspendOrganizationMembership
{
    public function __construct(private MembershipAccess $access, private AuditService $audit) {}

    public function handle(Request $request, Membership $member, string $reason): void
    {
        $this->access->withdraw($member, 'suspended');
        $this->audit->record($request, 'membership.suspend', 'membership', $member->id, workspaceId: $member->workspace_id, reasonCode: $reason);
        OrganizationMembershipSuspended::dispatch($member, $request->user()->id);
    }
}
