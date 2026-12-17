<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Offerings\Controllers;

use App\Modules\HealthcareAccess\Offerings\Models\ServiceOffering;
use App\Modules\HealthcareAccess\Offerings\Requests\ListOfferingsRequest;
use App\Modules\HealthcareAccess\Offerings\Resources\ServiceOfferingResource;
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
            ->when($filters['workspaceId'] ?? null, fn ($query, $value) => $query->where('service_offerings.workspace_id', $value));

        if (($filters['search'] ?? null) !== null) {
            SearchTerm::apply($offerings, ['service_catalog.name'], $filters['search']);
        }

        $page = $offerings->orderBy('service_offerings.id')->paginate(Page::size($request));

        return Page::response($request, $page, ServiceOfferingResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $offering = ServiceOffering::query()->with('service')->findOrFail($id);

        return response()->json((new ServiceOfferingResource($offering))->resolve($request));
    }
}
