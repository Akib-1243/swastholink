<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Controllers;

use App\Modules\Platform\Authorization\Services\RoleService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

final class RoleController
{
    public function change(Request $request, string $id, RoleService $roles): Response
    {
        abort_unless(ctype_digit($id), 404);
        $input = $request->validate(['roleCode' => 'required|string|max:64', 'workspaceId' => 'sometimes|required|uuid']);
        $roles->change($request, (int) $id, $input['roleCode'], $input['workspaceId'] ?? null, $request->routeIs('roles.grant'));

        return response()->noContent();
    }
}
