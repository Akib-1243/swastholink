<?php

declare(strict_types=1);

namespace App\Modules\Platform\Organizations\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Services\InvitationService;
use App\Modules\Platform\Organizations\Models\Organization;
use App\Modules\Platform\Organizations\Policies\OrganizationPolicy;
use App\Modules\Platform\Organizations\Requests\UpdateOrganizationRequest;
use App\Modules\Platform\Organizations\Resources\OrganizationResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

final class OrganizationController
{
    public function __construct(
        private readonly OrganizationPolicy $policy,
        private readonly AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $perPage = min(max((int) $request->integer('perPage', 20), 1), 100);
        $page = max((int) $request->integer('page', 1), 1);

        $paginator = Organization::query()
            ->whereHas('workspaces.memberships', fn ($q) => $q->where('user_id', $user->id)->eligible())
            ->orderBy('name')
            ->orderBy('id')
            ->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'data' => OrganizationResource::collection($paginator->items())->resolve($request),
            'meta' => [
                'page' => $paginator->currentPage(),
                'perPage' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $organization = $this->findOrFail($id);

        /** @var User $user */
        $user = $request->user();

        if (! $this->policy->view($user, $organization)) {
            abort(403, 'Not authorized to view this organization.');
        }

        return response()->json((new OrganizationResource($organization))->resolve($request));
    }

    public function update(UpdateOrganizationRequest $request, string $id): JsonResponse
    {
        $organization = $this->findOrFail($id);
        $validated = $request->validated();

        /** @var User $user */
        $user = $request->user();

        if (! $this->policy->update($user, $organization)) {
            abort(403, 'Not authorized to manage this organization.');
        }

        $organization->update(['name' => trim((string) $validated['name'])]);

        $this->audit->record($request, 'organization.update', 'organization', $organization->id, 'success', $user->id);

        return response()->json((new OrganizationResource($organization->refresh()))->resolve($request));
    }

    public function transition(Request $request, string $id, CapabilityResolver $permissions): JsonResponse
    {
        abort_unless($permissions->hasPlatformCapability($request->user(), 'organization.lifecycle'), 403);
        $organization = $this->findOrFail($id);
        $reason = $request->validate(['reasonCode' => ['required', Rule::in(AuditService::GOVERNANCE)]])['reasonCode'];
        $suspend = $request->routeIs('organizations.suspend');
        abort_unless($organization->status === ($suspend ? 'active' : 'suspended'), 409);
        $organization->update(['status' => $suspend ? 'suspended' : 'active']);
        if ($suspend) {
            foreach ($organization->workspaces()->pluck('id') as $workspaceId) {
                InvitationService::cancel($workspaceId);
            }
            $this->audit->record($request, 'organization.suspend', 'organization', $id, reasonCode: $reason);
        } else {
            $this->audit->record($request, 'organization.restore', 'organization', $id, reasonCode: $reason);
        }

        return response()->json((new OrganizationResource($organization))->resolve($request));
    }

    private function findOrFail(string $id): Organization
    {
        if (! Str::isUuid($id)) {
            abort(404, 'Organization not found.');
        }

        $organization = Organization::query()->find($id);

        if (! $organization instanceof Organization) {
            abort(404, 'Organization not found.');
        }

        return $organization;
    }
}
