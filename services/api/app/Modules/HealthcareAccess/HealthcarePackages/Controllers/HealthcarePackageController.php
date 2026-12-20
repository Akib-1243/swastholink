<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\HealthcarePackages\Controllers;

use App\Modules\HealthcareAccess\HealthcarePackages\Models\HealthcarePackage;
use App\Modules\HealthcareAccess\HealthcarePackages\Policies\HealthcarePackagePolicy;
use App\Modules\HealthcareAccess\HealthcarePackages\Queries\HealthcarePackageQuery;
use App\Modules\HealthcareAccess\HealthcarePackages\Requests\SaveHealthcarePackageRequest;
use App\Modules\HealthcareAccess\HealthcarePackages\Resources\HealthcarePackageResource;
use App\Modules\HealthcareAccess\HealthcarePackages\Services\HealthcarePackageService;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Http\ChangeStatusRequest;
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
            'publicationStatus' => ['sometimes', 'nullable', 'in:draft,published,archived'],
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

    /** {id}/archive: hides the package for good. */
    public function archive(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $package = $this->managed($request, $id);
        $this->service->archive($package, $request->integer('version'));
        $this->audit->record($request, 'package.archive', 'healthcare_package', $package->id, workspaceId: $package->workspace_id);

        return $this->package($request, $id);
    }

    /** Deletes a draft that was never published. */
    public function destroy(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $package = $this->managed($request, $id);
        $this->service->deleteDraft($package, $request->integer('version'));
        $this->audit->record($request, 'package.delete', 'healthcare_package', $package->id, workspaceId: $package->workspace_id);

        return response()->json(null, 204);
    }

    /** A package the user may see and manage, locked for the change. */
    private function managed(Request $request, string $id): HealthcarePackage
    {
        $package = $this->packages->visibleTo($request->user())->lockForUpdate()->findOrFail($id);
        abort_unless(app(HealthcarePackagePolicy::class)->manage($request->user(), $package->workspace_id), 403, 'You may not change this package.');

        return $package;
    }

    private function package(Request $request, string $id, int $status = 200): JsonResponse
    {
        $package = $this->packages->visibleTo($request->user())->findOrFail($id);

        return response()->json((new HealthcarePackageResource($package))->resolve($request), $status);
    }
}
