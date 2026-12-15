<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Specialties\Controllers;

use App\Modules\HealthcareNetwork\Specialties\Models\Specialty;
use App\Modules\HealthcareNetwork\Specialties\Policies\SpecialtyPolicy;
use App\Modules\HealthcareNetwork\Specialties\Requests\SaveSpecialtyRequest;
use App\Modules\HealthcareNetwork\Specialties\Resources\SpecialtyResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Catalog\CatalogList;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class SpecialtyController
{
    public function __construct(private SpecialtyPolicy $policy, private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $page = CatalogList::page($request, Specialty::query(), $this->policy->manage($request->user()));

        return Page::response($request, $page, SpecialtyResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $specialty = CatalogList::find(Specialty::query(), $id, $this->policy->manage($request->user()));

        return response()->json((new SpecialtyResource($specialty))->resolve($request));
    }

    public function store(SaveSpecialtyRequest $request): JsonResponse
    {
        $specialty = Specialty::query()->create($request->validated());
        $this->audit->record($request, 'specialty.create', 'specialty', $specialty->id);

        return response()->json((new SpecialtyResource($specialty))->resolve($request), 201);
    }

    public function update(SaveSpecialtyRequest $request, string $id): JsonResponse
    {
        $specialty = Specialty::query()->findOrFail($id);
        $specialty->changeAtVersion($request->integer('version'), $request->safe()->except('version'));
        $this->audit->record($request, 'specialty.update', 'specialty', $specialty->id);

        return response()->json((new SpecialtyResource($specialty))->resolve($request));
    }
}
