<?php

declare(strict_types=1);

namespace App\Modules\Platform\Locations\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Locations\Models\Location;
use App\Modules\Platform\Locations\Policies\LocationPolicy;
use App\Modules\Platform\Locations\Queries\LocationQuery;
use App\Modules\Platform\Locations\Requests\SaveLocationRequest;
use App\Modules\Platform\Locations\Resources\LocationResource;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class LocationController
{
    public function __construct(
        private LocationQuery $locations,
        private LocationPolicy $policy,
        private AuditService $audit,
    ) {}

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

    /** A new place where an organization works. */
    public function store(SaveLocationRequest $request): JsonResponse
    {
        $attributes = $request->locationAttributes();

        abort_unless(
            $this->policy->update($request->user(), $attributes['organization_id']),
            403,
            'You may not add a location to this organization.',
        );

        $location = Location::query()->create($attributes);
        $this->audit->record($request, 'location.create', 'location', $location->id);

        return response()->json((new LocationResource($location->refresh()))->resolve($request), 201);
    }

    /** A change to a place where an organization works. */
    public function update(SaveLocationRequest $request, string $id): JsonResponse
    {
        $location = $this->locations->visibleTo($request->user())->findOrFail($id);

        abort_unless(
            $this->policy->update($request->user(), $location->organization_id),
            403,
            'You may not change this location.',
        );

        $location->changeAtVersion((int) $request->validated('version'), $request->locationAttributes());
        $this->audit->record($request, 'location.update', 'location', $location->id);

        return response()->json((new LocationResource($location->refresh()))->resolve($request));
    }
}
