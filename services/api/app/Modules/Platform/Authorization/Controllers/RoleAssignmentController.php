<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Controllers;

use App\Modules\Platform\Authorization\Policies\RoleAssignmentPolicy;
use App\Modules\Platform\Authorization\Resources\RoleAssignmentResource;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** The roles one account holds. RoleController changes them. */
final class RoleAssignmentController
{
    public function index(Request $request, string $id, RoleAssignmentPolicy $policy): JsonResponse
    {
        abort_unless($policy->viewAny($request->user()), 403);
        abort_unless(Str::isUuid($id), 404);
        $account = User::query()->with(['roles', 'memberships.roles', 'memberships.workspace'])->findOrFail($id);

        $assignments = [];
        foreach ($account->roles->sortBy('code') as $role) {
            $assignments[] = ['role' => $role, 'workspaceId' => null, 'workspaceName' => null];
        }
        foreach ($account->memberships as $membership) {
            foreach ($membership->roles->sortBy('code') as $role) {
                $assignments[] = ['role' => $role, 'workspaceId' => $membership->workspace_id, 'workspaceName' => $membership->workspace?->name];
            }
        }

        return response()->json(['data' => RoleAssignmentResource::collection($assignments)->resolve($request)]);
    }
}
