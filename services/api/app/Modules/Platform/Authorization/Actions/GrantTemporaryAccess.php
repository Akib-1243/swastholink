<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Actions;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authorization\Exceptions\AccessScopeViolationException;
use App\Modules\Platform\Authorization\Exceptions\InvalidRoleAssignmentException;
use App\Modules\Platform\Authorization\Models\TemporaryAccessGrant;
use App\Modules\Platform\Memberships\Models\Membership;
use Illuminate\Http\Request;

/**
 * Lend one permission to an existing member until a set time.
 */
final class GrantTemporaryAccess
{
    public function __construct(private AuditService $audit) {}

    public function handle(Request $request, string $workspaceId, string $userId, string $capability, string $reason, int $hours): TemporaryAccessGrant
    {
        $actor = $request->user();
        abort_unless($actor->can('create', [Membership::class, $workspaceId]) && $actor->id !== $userId, 403);
        if (! in_array($capability, TemporaryAccessGrant::LENDABLE, true)) {
            throw new AccessScopeViolationException('This permission cannot be lent.');
        }
        Membership::query()->eligible()->where('workspace_id', $workspaceId)->where('user_id', $userId)->lockForUpdate()->firstOrFail();
        if (TemporaryAccessGrant::query()->active()->where('workspace_id', $workspaceId)->where('user_id', $userId)
            ->where('capability_code', $capability)->exists()) {
            throw new InvalidRoleAssignmentException('This person already has that temporary access.');
        }
        $grant = TemporaryAccessGrant::query()->create([
            'workspace_id' => $workspaceId, 'user_id' => $userId, 'capability_code' => $capability,
            'granted_by' => $actor->id, 'reason_code' => $reason, 'expires_at' => now()->addHours($hours),
        ]);
        $this->audit->record($request, 'temporary_access.grant', 'temporary_access', $grant->id, workspaceId: $workspaceId, reasonCode: $reason);

        return $grant;
    }
}
