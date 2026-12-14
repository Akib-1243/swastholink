<?php

declare(strict_types=1);

namespace App\Modules\Platform\Memberships\Services;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authentication\Notifications\ActionLink;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Models\Membership;
use App\Modules\Platform\Workspaces\Models\Workspace;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class InvitationService
{
    public function __construct(private OrganizationMembershipService $memberships, private AuditService $audit) {}

    private static function pending(): Builder
    {
        return DB::table('membership_invitations')->whereNull('accepted_at')->whereNull('revoked_at');
    }

    public static function cancel(?string $workspace, ?int $issuer = null): void
    {
        abort_if($workspace === null && $issuer === null, 400);
        self::pending()->when($workspace, fn ($q) => $q->where('workspace_id', $workspace))
            ->when($issuer, fn ($q) => $q->where('invited_by', $issuer))->update(['revoked_at' => now(), 'updated_at' => now()]);
    }

    private static function recipient(string $email): string
    {
        return hash_hmac('sha256', Str::lower(trim($email)), config('app.key'));
    }

    public static function cancelRecipient(string $workspace, string $email): void
    {
        self::pending()->where('workspace_id', $workspace)->where('recipient_digest', self::recipient($email))
            ->update(['revoked_at' => now(), 'updated_at' => now()]);
    }

    public function issue(Request $request, string $workspace, string $email): string
    {
        $actor = $request->user();
        abort_unless($actor->can('create', [Membership::class, $workspace]), 403);
        Workspace::query()->whereNotNull('organization_id')->findOrFail($workspace);
        abort_if(Membership::query()->where('workspace_id', $workspace)->whereIn('status', ['active', 'suspended'])
            ->whereHas('user', fn ($q) => $q->whereRaw('lower(email) = ?', [Str::lower(trim($email))]))->exists(), 409);
        $digest = self::recipient($email);
        abort_if(hash_equals($digest, self::recipient($actor->email)), 403);
        $prior = self::pending()->where('workspace_id', $workspace)->where('recipient_digest', $digest)->lockForUpdate()->first();
        if ($prior) {
            $this->revoke($request, $prior->id);
        }
        $id = (string) Str::uuid();
        $token = Str::random(64);
        DB::table('membership_invitations')->insert([
            'id' => $id, 'invited_by' => $actor->id, 'workspace_id' => $workspace, 'recipient_digest' => $digest,
            'token_digest' => hash('sha256', $token), 'expires_at' => now()->addDays(7), 'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->audit->record($request, 'invitation.issue', 'invitation', $id, workspaceId: $workspace);
        (new ActionLink('invitation', $token))->deliver($email);

        return $id;
    }

    public function revoke(Request $request, string $id): void
    {
        $invitation = self::pending()->where('id', $id)->lockForUpdate()->firstOrFail();
        abort_unless($request->user()->can('create', [Membership::class, $invitation->workspace_id]), 403);
        self::pending()->where('id', $id)->update(['revoked_at' => now(), 'updated_at' => now()]);
        $this->audit->record($request, 'invitation.revoke', 'invitation', $id, workspaceId: $invitation->workspace_id);
    }

    public function accept(Request $request, string $token): Membership
    {
        $actor = $request->user();
        abort_unless($actor->hasVerifiedEmail(), 403);
        $row = self::pending()->where('token_digest', hash('sha256', $token))->where('expires_at', '>', now())
            ->where('recipient_digest', self::recipient($actor->email))->lockForUpdate()->firstOrFail();
        $issuer = User::query()->where('status', 'active')->whereNotNull('email_verified_at')->findOrFail($row->invited_by);
        $member = $this->memberships->create($issuer, $row->workspace_id, $actor->id, 'workspace_member');
        $updated = self::pending()->where('id', $row->id)->where('expires_at', '>', now())->update(['accepted_at' => now(), 'updated_at' => now()]);
        abort_unless($updated === 1, 409);
        $this->audit->record($request, 'invitation.accept', 'invitation', $row->id, workspaceId: $row->workspace_id);
        $this->audit->record($request, 'membership.create', 'membership', $member->id, workspaceId: $row->workspace_id, roleCode: 'workspace_member');

        return $member;
    }
}
