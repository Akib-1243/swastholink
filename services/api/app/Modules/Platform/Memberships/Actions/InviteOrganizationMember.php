<?php

declare(strict_types=1);

namespace App\Modules\Platform\Memberships\Actions;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authentication\Notifications\ActionLink;
use App\Modules\Platform\Memberships\Exceptions\OrganizationMembershipConflictException;
use App\Modules\Platform\Memberships\Models\Membership;
use App\Modules\Platform\Memberships\Models\OrganizationInvitation;
use App\Modules\Platform\Memberships\Services\InvitationService;
use App\Modules\Platform\Workspaces\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Send a single-use invitation link, replacing any earlier one for the same address.
 */
final class InviteOrganizationMember
{
    public function __construct(private InvitationService $invitations, private AuditService $audit) {}

    /** @return string The invitation id. */
    public function handle(Request $request, string $workspace, string $email): string
    {
        $actor = $request->user();
        abort_unless($actor->can('create', [Membership::class, $workspace]), 403);
        Workspace::query()->whereNotNull('organization_id')->findOrFail($workspace);
        if (Membership::query()->where('workspace_id', $workspace)->whereIn('status', ['active', 'suspended'])
            ->whereHas('user', fn ($q) => $q->whereRaw('lower(email) = ?', [Str::lower(trim($email))]))->exists()) {
            throw new OrganizationMembershipConflictException;
        }
        $digest = OrganizationInvitation::recipientDigest($email);
        abort_if(hash_equals($digest, OrganizationInvitation::recipientDigest($actor->email)), 403);

        $prior = OrganizationInvitation::query()->pending()->where('workspace_id', $workspace)
            ->where('recipient_digest', $digest)->lockForUpdate()->first();
        if ($prior) {
            $this->invitations->revoke($request, $prior->id);
        }

        $token = Str::random(64);
        $invitation = OrganizationInvitation::query()->create([
            'workspace_id' => $workspace, 'invited_by' => $actor->id, 'recipient_digest' => $digest,
            'token_digest' => hash('sha256', $token), 'expires_at' => now()->addDays(7),
        ]);
        $this->audit->record($request, 'invitation.issue', 'invitation', $invitation->id, workspaceId: $workspace);
        (new ActionLink('invitation', $token))->deliver($email);

        return $invitation->id;
    }
}
