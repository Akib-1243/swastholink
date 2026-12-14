<?php

declare(strict_types=1);

namespace App\Modules\Platform\Workspaces\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Services\InvitationService;
use App\Modules\Platform\Memberships\Services\OrganizationMembershipService;
use App\Modules\Platform\Organizations\Models\Organization;
use App\Modules\Platform\Workspaces\Models\Workspace;
use App\Modules\Platform\Workspaces\Policies\WorkspacePolicy;
use App\Modules\Platform\Workspaces\Requests\UpdateWorkspaceRequest;
use App\Modules\Platform\Workspaces\Resources\WorkspaceResource;
use App\Modules\Platform\Workspaces\Services\WorkspaceContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

final class WorkspaceController
{
    public function __construct(
        private readonly WorkspacePolicy $policy,
        private readonly AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $workspaces = Workspace::query()
            ->whereHas('memberships', fn ($q) => $q->where('user_id', $user->id)->eligible())
            ->orderBy('name')
            ->orderBy('id')
            ->get();

        return response()->json(WorkspaceResource::collection($workspaces)->resolve($request));
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $workspace = $this->findOrFail($id);

        /** @var User $user */
        $user = $request->user();

        if (! $this->policy->view($user, $workspace)) {
            abort(403, 'Not authorized to view this workspace.');
        }

        WorkspaceContext::bind($request, $user, $workspace);

        return response()->json((new WorkspaceResource($workspace))->resolve($request));
    }

    public function update(UpdateWorkspaceRequest $request, string $id): JsonResponse
    {
        $workspace = $this->findOrFail($id);
        $validated = $request->validated();

        /** @var User $user */
        $user = $request->user();

        if (! $this->policy->update($user, $workspace)) {
            abort(403, 'Not authorized to manage this workspace.');
        }

        WorkspaceContext::bind($request, $user, $workspace);
        $workspace->update(['name' => trim((string) $validated['name'])]);

        $this->audit->record($request, 'workspace.update', 'workspace', $workspace->id, 'success', $user->id, $workspace->id);

        return response()->json((new WorkspaceResource($workspace->refresh()))->resolve($request));
    }

    public function create(Request $request, string $id, OrganizationMembershipService $memberships): JsonResponse
    {
        abort_unless(Str::isUuid($id) && $memberships->ownsOrganization($request->user(), $id), 403);
        $org = Organization::query()->where('status', 'active')->lockForUpdate()->findOrFail($id);
        $data = $request->validate(['name' => 'required|string|max:150']);
        $workspace = $org->workspaces()->create(['name' => trim($data['name']), 'status' => 'active']);
        $memberships->bootstrap($workspace, $request->user());
        $this->audit->record($request, 'workspace.create', 'workspace', $workspace->id, workspaceId: $workspace->id, roleCode: 'workspace_owner');

        return response()->json((new WorkspaceResource($workspace))->resolve($request), 201);
    }

    public function transition(Request $request, string $id, CapabilityResolver $permissions): JsonResponse
    {
        abort_unless($permissions->hasPlatformCapability($request->user(), 'organization.lifecycle'), 403);
        $workspace = $this->findOrFail($id);
        abort_unless($workspace->organization?->status === 'active', 409);
        $reason = $request->validate(['reasonCode' => ['required', Rule::in(AuditService::GOVERNANCE)]])['reasonCode'];
        $suspend = $request->routeIs('workspaces.suspend');
        abort_unless($workspace->status === ($suspend ? 'active' : 'suspended'), 409);
        $workspace->update(['status' => $suspend ? 'suspended' : 'active']);
        if ($suspend) {
            InvitationService::cancel($id);
            $this->audit->record($request, 'workspace.suspend', 'workspace', $id, workspaceId: $id, reasonCode: $reason);
        } else {
            $this->audit->record($request, 'workspace.restore', 'workspace', $id, workspaceId: $id, reasonCode: $reason);
        }

        return response()->json((new WorkspaceResource($workspace))->resolve($request));
    }

    private function findOrFail(string $id): Workspace
    {
        if (! Str::isUuid($id)) {
            abort(404, 'Workspace not found.');
        }

        $workspace = Workspace::query()->find($id);

        if (! $workspace instanceof Workspace) {
            abort(404, 'Workspace not found.');
        }

        return $workspace;
    }
}
