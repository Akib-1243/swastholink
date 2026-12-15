<?php

declare(strict_types=1);

namespace App\Modules\Platform\Organizations\Actions;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Memberships\Services\InvitationService;
use App\Modules\Platform\Organizations\Models\Organization;
use Illuminate\Http\Request;

/**
 * Suspend or restore an organization. Suspending also cancels its open invitations.
 */
final class ChangeOrganizationStatus
{
    public function __construct(private AuditService $audit) {}

    public function handle(Request $request, Organization $organization, bool $suspend, string $reason): void
    {
        abort_unless($organization->status === ($suspend ? 'active' : 'suspended'), 409);
        $organization->update(['status' => $suspend ? 'suspended' : 'active']);
        if ($suspend) {
            foreach ($organization->workspaces()->pluck('id') as $workspaceId) {
                InvitationService::cancel($workspaceId);
            }
            $this->audit->record($request, 'organization.suspend', 'organization', $organization->id, reasonCode: $reason);
        } else {
            $this->audit->record($request, 'organization.restore', 'organization', $organization->id, reasonCode: $reason);
        }
    }
}
