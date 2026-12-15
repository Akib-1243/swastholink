<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Controllers;

use App\Modules\Platform\Authorization\Policies\PermissionPolicy;
use App\Modules\Platform\Authorization\Services\PermissionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** What each role may do. Read only: changes are made with authorization:permission. */
final class PermissionController
{
    public function index(Request $request, PermissionPolicy $policy, PermissionService $permissions): JsonResponse
    {
        abort_unless($policy->viewAny($request->user()), 403);

        return response()->json($permissions->catalogue());
    }
}
