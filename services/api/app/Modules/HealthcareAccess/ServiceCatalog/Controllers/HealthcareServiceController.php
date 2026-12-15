<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\ServiceCatalog\Controllers;

use App\Modules\HealthcareAccess\ServiceCatalog\Models\HealthcareService;
use App\Modules\HealthcareAccess\ServiceCatalog\Policies\HealthcareServicePolicy;
use App\Modules\HealthcareAccess\ServiceCatalog\Requests\StoreHealthcareServiceRequest;
use App\Modules\HealthcareAccess\ServiceCatalog\Resources\HealthcareServiceResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Catalog\CatalogList;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class HealthcareServiceController
{
    public function __construct(private HealthcareServicePolicy $policy, private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $page = CatalogList::page($request, HealthcareService::query(), $this->policy->manage($request->user()));

        return Page::response($request, $page, HealthcareServiceResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $service = CatalogList::find(HealthcareService::query(), $id, $this->policy->manage($request->user()));

        return response()->json((new HealthcareServiceResource($service))->resolve($request));
    }

    public function store(StoreHealthcareServiceRequest $request): JsonResponse
    {
        $service = HealthcareService::query()->create($request->attributesToSave());
        $this->audit->record($request, 'service.create', 'healthcare_service', $service->id);

        return response()->json((new HealthcareServiceResource($service))->resolve($request), 201);
    }

    public function update(StoreHealthcareServiceRequest $request, string $id): JsonResponse
    {
        $service = HealthcareService::query()->findOrFail($id);
        $service->changeAtVersion($request->integer('version'), $request->attributesToSave());
        $this->audit->record($request, 'service.update', 'healthcare_service', $service->id);

        return response()->json((new HealthcareServiceResource($service))->resolve($request));
    }
}
