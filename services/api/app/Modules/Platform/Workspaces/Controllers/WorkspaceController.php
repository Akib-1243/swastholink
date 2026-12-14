<?php

declare(strict_types=1);

namespace App\Modules\Platform\Workspaces\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Workspaces\Models\Workspace;
use App\Modules\Platform\Workspaces\Policies\WorkspacePolicy;
use App\Modules\Platform\Workspaces\Requests\UpdateWorkspaceRequest;
use App\Modules\Platform\Workspaces\Resources\WorkspaceResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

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
            ->whereHas('memberships', fn ($q) => $q->where('user_id', $user->id)->where('status', 'active'))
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

        $workspace->update(['name' => trim((string) $validated['name'])]);

        $this->audit->record($request, 'workspace.update', 'workspace', $workspace->id, 'success', $user->id, $workspace->id);

        return response()->json((new WorkspaceResource($workspace->refresh()))->resolve($request));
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
