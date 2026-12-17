<?php

declare(strict_types=1);

namespace App\Modules\Platform\Organizations\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Organizations\Models\Department;
use App\Modules\Platform\Organizations\Models\Organization;
use App\Modules\Platform\Organizations\Policies\DepartmentPolicy;
use App\Modules\Platform\Organizations\Requests\StoreDepartmentRequest;
use App\Modules\Platform\Organizations\Resources\DepartmentResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

final class DepartmentController
{
    public function __construct(private DepartmentPolicy $policy, private AuditService $audit) {}

    public function index(Request $request, string $id): JsonResponse
    {
        $organization = $this->organization($id);
        abort_unless($this->policy->viewAny($request->user(), $organization), 403);
        $departments = Department::query()->where('organization_id', $organization->id)->orderBy('name')->orderBy('id')->get();

        return response()->json(['data' => DepartmentResource::collection($departments)->resolve($request)]);
    }

    public function store(StoreDepartmentRequest $request, string $id): JsonResponse
    {
        $organization = $this->organization($id);
        $department = Department::query()->create([...$request->safe()->only(['name', 'code']), 'organization_id' => $organization->id, 'status' => 'active']);
        $this->audit->record($request, 'department.create', 'department', $department->id);

        return response()->json((new DepartmentResource($department))->resolve($request), 201);
    }

    public function update(StoreDepartmentRequest $request, string $id, string $departmentId): JsonResponse
    {
        $organization = $this->organization($id);
        abort_unless(Str::isUuid($departmentId), 404);
        $department = Department::query()->where('organization_id', $organization->id)->lockForUpdate()->findOrFail($departmentId);
        $department->update($request->validated());
        $this->audit->record($request, 'department.update', 'department', $department->id);

        return response()->json((new DepartmentResource($department))->resolve($request));
    }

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
