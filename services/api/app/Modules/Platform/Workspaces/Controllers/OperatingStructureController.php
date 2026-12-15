<?php

declare(strict_types=1);

namespace App\Modules\Platform\Workspaces\Controllers;

use App\Modules\Platform\Organizations\Contracts\OrganizationReader;
use App\Modules\Platform\Workspaces\Models\OperatingStructure;
use App\Modules\Platform\Workspaces\Policies\OperatingStructurePolicy;
use App\Modules\Platform\Workspaces\Resources\OperatingStructureResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

final class OperatingStructureController
{
    public function show(Request $request, string $id, OrganizationReader $organizations, OperatingStructurePolicy $policy): JsonResponse
    {
        abort_unless(Str::isUuid($id), 404);
        $user = $request->user();
        $workspace = $organizations->workspaceFor($user, $id);
        abort_unless($workspace !== null && $policy->view($user, $workspace), 403);
        $structure = OperatingStructure::of($workspace, $organizations->organizationFor($user, $id), $policy->viewWholeOrganization($user, $workspace));

        return response()->json((new OperatingStructureResource($structure))->resolve($request));
    }
}
