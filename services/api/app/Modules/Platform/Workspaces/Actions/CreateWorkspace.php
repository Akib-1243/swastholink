<?php

declare(strict_types=1);

namespace App\Modules\Platform\Workspaces\Actions;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Memberships\Services\OrganizationMembershipService;
use App\Modules\Platform\Organizations\Models\Organization;
use App\Modules\Platform\Workspaces\Models\Workspace;
use Illuminate\Http\Request;

/**
 * Add a workspace to an organization and make the user its owner.
 */
final class CreateWorkspace
{
    public function __construct(private OrganizationMembershipService $memberships, private AuditService $audit) {}

    public function handle(Request $request, Organization $organization, string $name): Workspace
    {
        $workspace = $organization->workspaces()->create(['name' => trim($name), 'status' => 'active']);
        $this->memberships->bootstrap($workspace, $request->user());
        $this->audit->record($request, 'workspace.create', 'workspace', $workspace->id, workspaceId: $workspace->id, roleCode: 'workspace_owner');

        return $workspace;
    }
}
