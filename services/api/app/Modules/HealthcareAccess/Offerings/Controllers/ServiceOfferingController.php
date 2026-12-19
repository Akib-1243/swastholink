<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Offerings\Controllers;

use App\Modules\HealthcareAccess\Offerings\Actions\CreateOffering;
use App\Modules\HealthcareAccess\Offerings\Actions\UpdateOffering;
use App\Modules\HealthcareAccess\Offerings\Models\ServiceOffering;
use App\Modules\HealthcareAccess\Offerings\Requests\ListOfferingsRequest;
use App\Modules\HealthcareAccess\Offerings\Requests\StoreOfferingRequest;
use App\Modules\HealthcareAccess\Offerings\Requests\UpdateOfferingRequest;
use App\Modules\HealthcareAccess\Offerings\Resources\ServiceOfferingResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Http\Page;
use App\Shared\Support\SearchTerm;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The services that providers offer, so a patient can choose one to book. */
final class ServiceOfferingController
{
    public function index(ListOfferingsRequest $request): JsonResponse
    {
        $filters = $request->validated();
        $offerings = ServiceOffering::query()->with('service')
            ->join('service_catalog', 'service_catalog.id', '=', 'service_offerings.service_id')
            ->select('service_offerings.*')
            ->where('service_offerings.status', 'active')
            // A draft or suspended offering is not shown; older rows have no publication status yet.
            ->where(fn ($query) => $query->whereNull('service_offerings.publication_status')->orWhere('service_offerings.publication_status', 'published'))
            ->when($filters['workspaceId'] ?? null, fn ($query, $value) => $query->where('service_offerings.workspace_id', $value));

        if (($filters['search'] ?? null) !== null) {
            SearchTerm::apply($offerings, ['service_catalog.name'], $filters['search']);
        }

        $page = $offerings->orderBy('service_offerings.id')->paginate(Page::size($request));

        return Page::response($request, $page, ServiceOfferingResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $offering = ServiceOffering::query()->with('service')
            ->where(fn ($query) => $query->whereNull('publication_status')->orWhere('publication_status', 'published'))
            ->findOrFail($id);

        return response()->json((new ServiceOfferingResource($offering))->resolve($request));
    }

    public function store(StoreOfferingRequest $request, CreateOffering $create, AuditService $audit): JsonResponse
    {
        $offering = $create->handle($request->validated(), $request->user());
        $audit->record($request, 'service_offering.create', 'service_offering', $offering->id, workspaceId: $offering->workspace_id);

        return response()->json((new ServiceOfferingResource($offering->refresh()->load('service')))->resolve($request), 201);
    }

    /** A manager changes or publishes an offering of their workspace, draft or not. */
    public function update(UpdateOfferingRequest $request, UpdateOffering $update, AuditService $audit, string $id): JsonResponse
    {
        $offering = ServiceOffering::query()->findOrFail($id);
        $offering = $update->handle($offering, $request->validated(), $request->user());
        $audit->record($request, 'service_offering.update', 'service_offering', $offering->id, workspaceId: $offering->workspace_id);

        return response()->json((new ServiceOfferingResource($offering->load('service')))->resolve($request));
    }
}
