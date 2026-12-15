<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\HealthcarePackages\Controllers;

use App\Modules\HealthcareAccess\HealthcarePackages\Models\HealthcarePackage;
use App\Modules\HealthcareAccess\HealthcarePackages\Queries\HealthcarePackageQuery;
use App\Modules\HealthcareAccess\HealthcarePackages\Requests\SaveHealthcarePackageRequest;
use App\Modules\HealthcareAccess\HealthcarePackages\Resources\HealthcarePackageResource;
use App\Modules\HealthcareAccess\HealthcarePackages\Services\HealthcarePackageService;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class HealthcarePackageController
{
    public function __construct(
        private HealthcarePackageQuery $packages,
        private HealthcarePackageService $service,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'search' => ['sometimes', 'nullable', 'string', 'max:100'],
            'workspaceId' => ['sometimes', 'nullable', 'uuid'],
            'publicationStatus' => ['sometimes', 'nullable', 'in:draft,published'],
        ]);

        return Page::response($request, $this->packages->paginate($request->user(), $filters, Page::size($request)), HealthcarePackageResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->package($request, $id);
    }

    public function store(SaveHealthcarePackageRequest $request): JsonResponse
    {
        $workspaceId = (string) $request->validated('workspaceId');
        $package = $this->service->create($workspaceId, $request->safe()->except('workspaceId'));
        $this->audit->record($request, 'package.create', 'healthcare_package', $package->id, workspaceId: $workspaceId);

        return $this->package($request, $package->id, 201);
    }

    public function update(SaveHealthcarePackageRequest $request, string $id): JsonResponse
    {
        $package = HealthcarePackage::query()->whereKey($id)->sole();
        $this->service->update($package, $request->integer('version'), $request->safe()->except('version'));
        $this->audit->record($request, 'package.update', 'healthcare_package', $package->id, workspaceId: $package->workspace_id);

        return $this->package($request, $id);
    }

    private function package(Request $request, string $id, int $status = 200): JsonResponse
    {
        $package = $this->packages->visibleTo($request->user())->findOrFail($id);

        return response()->json((new HealthcarePackageResource($package))->resolve($request), $status);
    }
}
