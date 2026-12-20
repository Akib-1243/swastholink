<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\HealthcareFacilities\Controllers;

use App\Modules\HealthcareNetwork\HealthcareFacilities\Actions\CreateFacility;
use App\Modules\HealthcareNetwork\HealthcareFacilities\Models\HealthcareFacility;
use App\Modules\HealthcareNetwork\HealthcareFacilities\Queries\FacilityQuery;
use App\Modules\HealthcareNetwork\HealthcareFacilities\Requests\StoreFacilityRequest;
use App\Modules\HealthcareNetwork\HealthcareFacilities\Resources\FacilityResource;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class FacilityController
{
    public function __construct(private FacilityQuery $facilities, private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'search' => ['sometimes', 'nullable', 'string', 'max:100'],
            'district' => ['sometimes', 'nullable', 'string', 'max:100'],
            'healthcareOrganizationId' => ['sometimes', 'nullable', 'uuid'],
        ]);

        return Page::response($request, $this->facilities->paginate($request->user(), $filters, Page::size($request)), FacilityResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return response()->json((new FacilityResource($this->facilities->visibleTo($request->user())->findOrFail($id)))->resolve($request));
    }

    public function store(StoreFacilityRequest $request, CreateFacility $create): JsonResponse
    {
        /** @var array{name: string, district: string, city?: string|null, address?: string|null, phone?: string|null, opening_hours?: list<array{weekday: int, opens: string, closes: string}>|null, open_24_hours?: bool, latitude?: float|string|null, longitude?: float|string|null} $data */
        $data = $request->columns();
        $facility = $create->handle(HealthcareOrganization::query()->whereKey($request->validated('healthcareOrganizationId'))->sole(), $data);
        $this->audit->record($request, 'facility.create', 'healthcare_facility', $facility->id);

        return response()->json((new FacilityResource($facility))->resolve($request), 201);
    }

    public function update(StoreFacilityRequest $request, string $id): JsonResponse
    {
        $facility = HealthcareFacility::query()->findOrFail($id);
        $facility->changeAtVersion($request->integer('version'), $request->columns());
        $this->audit->record($request, 'facility.update', 'healthcare_facility', $facility->id);

        return response()->json((new FacilityResource($facility))->resolve($request));
    }
}
