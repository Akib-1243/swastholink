<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Controllers;

use App\Modules\Platform\Authorization\Requests\AssignRoleRequest;
use App\Modules\Platform\Authorization\Services\RoleService;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

final class RoleController
{
    public function change(AssignRoleRequest $request, string $id, RoleService $roles): Response
    {
        abort_unless(Str::isUuid($id), 404);
        $input = $request->validated();
        $roles->change($request, $id, $input['roleCode'], $input['workspaceId'] ?? null, $request->routeIs('roles.grant'));

        return response()->noContent();
    }
}
