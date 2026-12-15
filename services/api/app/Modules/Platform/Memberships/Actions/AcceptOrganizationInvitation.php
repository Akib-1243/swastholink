<?php

declare(strict_types=1);

namespace App\Modules\Platform\Memberships\Actions;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Models\Membership;
use App\Modules\Platform\Memberships\Models\OrganizationInvitation;
use App\Modules\Platform\Memberships\Services\OrganizationMembershipService;
use Illuminate\Http\Request;

/**
 * Join a workspace. The link works once, and only for the address it was sent to.
 */
final class AcceptOrganizationInvitation
{
    public function __construct(private OrganizationMembershipService $memberships, private AuditService $audit) {}

    public function handle(Request $request, string $token): Membership
    {
        $actor = $request->user();
        abort_unless($actor->hasVerifiedEmail(), 403);
        $invitation = OrganizationInvitation::query()->pending()->where('token_digest', hash('sha256', $token))
            ->where('expires_at', '>', now())->where('recipient_digest', OrganizationInvitation::recipientDigest($actor->email))
            ->lockForUpdate()->firstOrFail();
        $issuer = User::query()->where('status', 'active')->whereNotNull('email_verified_at')->findOrFail($invitation->invited_by);
        $member = $this->memberships->create($issuer, $invitation->workspace_id, $actor->id, 'workspace_member');
        $updated = OrganizationInvitation::query()->pending()->whereKey($invitation->id)
            ->where('expires_at', '>', now())->update(['accepted_at' => now()]);
        abort_unless($updated === 1, 409);
        $this->audit->record($request, 'invitation.accept', 'invitation', $invitation->id, workspaceId: $invitation->workspace_id);
        $this->audit->record($request, 'membership.create', 'membership', $member->id, workspaceId: $invitation->workspace_id, roleCode: 'workspace_member');

        return $member;
    }
}
