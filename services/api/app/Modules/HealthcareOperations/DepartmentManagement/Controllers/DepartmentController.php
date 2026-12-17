<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\DepartmentManagement\Controllers;

use App\Modules\Platform\Organizations\Models\Department;
use App\Modules\Platform\Organizations\Models\Organization;
use App\Modules\Platform\Organizations\Policies\DepartmentPolicy;
use App\Modules\Platform\Organizations\Resources\DepartmentResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

final class DepartmentController
{
    public function __construct(private DepartmentPolicy $policy) {}

    /** Read one department. It is only visible inside its own organisation. */
    public function show(Request $request, string $id, string $departmentId): JsonResponse
    {
        $organization = $this->organization($id);
        abort_unless(Str::isUuid($departmentId), 404);
        abort_unless($this->policy->viewAny($request->user(), $organization), 403);
        $department = Department::query()->where('organization_id', $organization->id)->findOrFail($departmentId);

        return response()->json((new DepartmentResource($department))->resolve($request));
    }

    private function organization(string $id): Organization
    {
        abort_unless(Str::isUuid($id), 404);

        return Organization::query()->findOrFail($id);
    }
}
