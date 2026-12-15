<?php

declare(strict_types=1);

namespace App\Modules\Platform\Workspaces\Actions;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Memberships\Services\InvitationService;
use App\Modules\Platform\Workspaces\Models\Workspace;
use Illuminate\Http\Request;

/**
 * Suspend or restore a workspace. Suspending also cancels its open invitations.
 */
final class ChangeWorkspaceStatus
{
    public function __construct(private AuditService $audit) {}

    public function handle(Request $request, Workspace $workspace, bool $suspend, string $reason): void
    {
        abort_unless($workspace->status === ($suspend ? 'active' : 'suspended'), 409);
        $workspace->update(['status' => $suspend ? 'suspended' : 'active']);
        if ($suspend) {
            InvitationService::cancel($workspace->id);
            $this->audit->record($request, 'workspace.suspend', 'workspace', $workspace->id, workspaceId: $workspace->id, reasonCode: $reason);
        } else {
            $this->audit->record($request, 'workspace.restore', 'workspace', $workspace->id, workspaceId: $workspace->id, reasonCode: $reason);
        }
    }
}
