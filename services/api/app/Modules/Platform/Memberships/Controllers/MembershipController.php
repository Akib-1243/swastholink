<?php

declare(strict_types=1);

namespace App\Modules\Platform\Memberships\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Events\OrganizationMemberAdded;
use App\Modules\Platform\Memberships\Models\Membership;
use App\Modules\Platform\Memberships\Policies\MembershipPolicy;
use App\Modules\Platform\Memberships\Queries\OrganizationMembershipQuery;
use App\Modules\Platform\Memberships\Requests\StoreMembershipRequest;
use App\Modules\Platform\Memberships\Resources\MembershipResource;
use App\Modules\Platform\Memberships\Services\OrganizationMembershipService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

final class MembershipController
{
    public function __construct(
        private readonly MembershipPolicy $policy,
        private readonly OrganizationMembershipService $memberships,
        private readonly OrganizationMembershipQuery $query,
        private readonly AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $perPage = min(max((int) $request->integer('perPage', 20), 1), 100);
        $page = max((int) $request->integer('page', 1), 1);

        $workspaceId = $request->validate(['workspaceId' => 'sometimes|uuid'])['workspaceId'] ?? null;
        abort_if($workspaceId !== null && ! $this->policy->create($user, $workspaceId), 403);
        $paginator = $workspaceId === null
            ? $this->query->forUser($user, $page, $perPage)
            : $this->query->forWorkspace($workspaceId, $page, $perPage);

        return response()->json([
            'data' => MembershipResource::collection($paginator->items())->resolve($request),
            'meta' => [
                'page' => $paginator->currentPage(),
                'perPage' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        /** @var User $actor */
        $actor = $request->user();
        $membership = $this->findOrFail($id);

        if (! $this->policy->view($actor, $membership)) {
            abort(403, 'Not authorized to view this membership.');
        }

        return response()->json((new MembershipResource($membership))->resolve($request));
    }

    public function store(StoreMembershipRequest $request): JsonResponse
    {
        $validated = $request->validated();

        /** @var User $actor */
        $actor = $request->user();
        $workspaceId = (string) $validated['workspaceId'];

        if (! $this->policy->create($actor, $workspaceId)) {
            abort(403, 'Not authorized to manage memberships in this workspace.');
        }

        $membership = $this->memberships->create(
            $actor,
            $workspaceId,
            (string) $validated['userId'],
            (string) $validated['roleCode'],
        );

        $this->audit->record($request, 'membership.create', 'membership', $membership->id, 'success', $actor->id, $workspaceId, roleCode: $validated['roleCode']);
        OrganizationMemberAdded::dispatch($membership, $actor->id);

        return response()->json((new MembershipResource($membership))->resolve($request), 201);
    }

    public function transition(Request $request, string $id): JsonResponse
    {
        $member = $this->findOrFail($id);
        $action = match ($request->route()->getName()) {
            'memberships.suspend' => 'suspend',
            'memberships.reactivate' => 'reactivate',
            'memberships.leave' => 'leave',
            'memberships.revoke' => 'revoke',
            default => abort(404),
        };
        $reason = $request->validate(['reasonCode' => ['required', Rule::in(AuditService::GOVERNANCE)]])['reasonCode'];
        $updated = $this->memberships->transition($request, $member, $action, $reason);

        return response()->json((new MembershipResource($updated))->resolve($request));
    }

    private function findOrFail(string $id): Membership
    {
        if (! Str::isUuid($id)) {
            abort(404, 'Membership not found.');
        }

        $membership = $this->memberships->findWithRoles($id);

        if (! $membership instanceof Membership) {
            abort(404, 'Membership not found.');
        }

        return $membership;
    }
}
