<?php

declare(strict_types=1);

namespace App\Modules\Platform\Locations\Controllers;

use App\Modules\Platform\Locations\Queries\LocationQuery;
use App\Modules\Platform\Locations\Resources\LocationResource;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class LocationController
{
    public function __construct(private LocationQuery $locations) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'organizationId' => ['sometimes', 'nullable', 'uuid'],
            'facilityId' => ['sometimes', 'nullable', 'uuid'],
            'status' => ['sometimes', 'nullable', 'in:active,inactive'],
            'search' => ['sometimes', 'nullable', 'string', 'max:100'],
        ]);

        return Page::response($request, $this->locations->paginate($request->user(), $filters, Page::size($request)), LocationResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return response()->json((new LocationResource($this->locations->visibleTo($request->user())->findOrFail($id)))->resolve($request));
    }
}
