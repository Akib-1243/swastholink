<?php

declare(strict_types=1);

namespace App\Modules\Clinical\CarePlans\Controllers;

use App\Modules\Clinical\CarePlans\Models\CarePlan;
use App\Modules\Clinical\CarePlans\Requests\StoreCarePlanRequest;
use App\Modules\Clinical\CarePlans\Resources\CarePlanResource;
use App\Modules\Clinical\PatientRecords\Controllers\ClinicalEntryController;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use Illuminate\Http\JsonResponse;

final class CarePlanController extends ClinicalEntryController
{
    public function store(StoreCarePlanRequest $request): JsonResponse
    {
        return $this->create($request);
    }

    public function amend(StoreCarePlanRequest $request, string $id): JsonResponse
    {
        return $this->correct($request, $id);
    }

    protected function entry(): ClinicalEntry
    {
        return new CarePlan;
    }

    protected function resource(): string
    {
        return CarePlanResource::class;
    }
}
