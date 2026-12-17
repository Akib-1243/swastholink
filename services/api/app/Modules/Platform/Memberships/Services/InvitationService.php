<?php

declare(strict_types=1);

namespace App\Modules\Platform\Memberships\Services;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Models\Membership;
use App\Modules\Platform\Memberships\Models\OrganizationInvitation;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

final class InvitationService
{
    public function __construct(private AuditService $audit) {}

    public static function cancel(?string $workspace, ?int $issuer = null): void
    {
        abort_if($workspace === null && $issuer === null, 400);
        OrganizationInvitation::query()->pending()
            ->when($workspace, fn ($q) => $q->where('workspace_id', $workspace))
            ->when($issuer, fn ($q) => $q->where('invited_by', $issuer))
            ->update(['revoked_at' => now()]);
    }

    public static function cancelRecipient(string $workspace, string $email): void
    {
        OrganizationInvitation::query()->pending()->where('workspace_id', $workspace)
            ->where('recipient_digest', OrganizationInvitation::recipientDigest($email))
            ->update(['revoked_at' => now()]);
    }

    /**
     * Open invitations that can still be accepted.
     *
     * @return LengthAwarePaginator<int, OrganizationInvitation>
     */
    public function paginateOpen(User $actor, string $workspace, int $page, int $perPage): LengthAwarePaginator
    {
        abort_unless($actor->can('create', [Membership::class, $workspace]), 403);

        return OrganizationInvitation::query()->pending()->where('workspace_id', $workspace)
            ->where('expires_at', '>', now())->with('inviter')
            ->orderByDesc('created_at')->orderBy('id')
            ->paginate($perPage, ['*'], 'page', $page);
    }

    public function revoke(Request $request, string $id): void
    {
        $invitation = OrganizationInvitation::query()->pending()->lockForUpdate()->findOrFail($id);
        abort_unless($request->user()->can('create', [Membership::class, $invitation->workspace_id]), 403);
        $invitation->forceFill(['revoked_at' => now()])->save();
        $this->audit->record($request, 'invitation.revoke', 'invitation', $id, workspaceId: $invitation->workspace_id);
    }

    /**
     * One invitation, visible only to a member who may manage that workspace's memberships.
     *
     * The workspace scope is taken from the invitation itself, so the capability
     * is checked against the workspace that issued it rather than the caller's.
     */
    public function find(Request $request, string $id): OrganizationInvitation
    {
        $invitation = OrganizationInvitation::query()->with('inviter')->findOrFail($id);
        abort_unless($request->user()->can('create', [Membership::class, $invitation->workspace_id]), 403);

        return $invitation;
    }
}
