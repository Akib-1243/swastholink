<?php

declare(strict_types=1);

namespace App\Modules\Platform\Memberships\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Models\Membership;
use App\Modules\Platform\Memberships\Policies\MembershipPolicy;
use App\Modules\Platform\Memberships\Resources\MembershipResource;
use App\Modules\Platform\Memberships\Services\OrganizationMembershipService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

final class MembershipController
{
    public function __construct(
        private readonly MembershipPolicy $policy,
        private readonly OrganizationMembershipService $memberships,
        private readonly AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $perPage = min(max((int) $request->integer('perPage', 20), 1), 100);
        $page = max((int) $request->integer('page', 1), 1);

        $paginator = $this->memberships->paginateForUser($user, $page, $perPage);

        return response()->json([
            'data' => MembershipResource::collection($paginator->items())->resolve($request),
            'meta' => [
                'page' => $paginator->currentPage(),
                'perPage' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }

    public function revoke(Request $request, string $id): JsonResponse
    {
        if (! Str::isUuid($id)) {
            abort(404, 'Membership not found.');
        }

        $validated = $request->validate([
            'reasonCode' => ['required', 'string', 'max:100'],
        ]);

        /** @var User $actor */
        $actor = $request->user();
        $membership = $this->memberships->findWithRoles($id);

        if (! $membership instanceof Membership) {
            abort(404, 'Membership not found.');
        }

        if (! $this->policy->revoke($actor, $membership)) {
            abort(403, 'Not authorized to manage memberships in this workspace.');
        }

        $updated = $this->memberships->revokeWithLastOwnerGuard($membership);

        $this->audit->record($request, 'membership.revoke', 'membership', $updated->id, 'success', $actor->id, $updated->workspace_id, (string) $validated['reasonCode']);

        return response()->json((new MembershipResource($updated))->resolve($request));
    }
}
