<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Specialties\Controllers;

use App\Modules\HealthcareNetwork\Specialties\Models\Specialty;
use App\Modules\HealthcareNetwork\Specialties\Policies\SpecialtyPolicy;
use App\Modules\HealthcareNetwork\Specialties\Requests\SaveSpecialtyRequest;
use App\Modules\HealthcareNetwork\Specialties\Resources\SpecialtyResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Http\Page;
use App\Shared\Support\SearchTerm;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class SpecialtyController
{
    public function __construct(private SpecialtyPolicy $policy, private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'search' => ['sometimes', 'nullable', 'string', 'max:100'],
            'status' => ['sometimes', 'nullable', 'in:active,inactive'],
        ]);
        // Retired specialties are visible only to the people who maintain the list.
        $status = $this->policy->manage($request->user()) ? ($filters['status'] ?? null) : 'active';
        $query = Specialty::query()->when($status, fn ($q) => $q->where('status', $status));
        SearchTerm::apply($query, ['name', 'code'], $filters['search'] ?? null);

        return Page::response($request, $query->orderBy('name')->orderBy('id')->paginate(Page::size($request)), SpecialtyResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $specialty = Specialty::query()->findOrFail($id);
        abort_unless($specialty->status === 'active' || $this->policy->manage($request->user()), 404);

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
