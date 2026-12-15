<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Observations\Controllers;

use App\Modules\Clinical\Observations\Models\Observation;
use App\Modules\Clinical\Observations\Requests\StoreObservationRequest;
use App\Modules\Clinical\Observations\Resources\ObservationResource;
use App\Modules\Clinical\PatientRecords\Controllers\ClinicalEntryController;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use Illuminate\Http\JsonResponse;

final class ObservationController extends ClinicalEntryController
{
    public function store(StoreObservationRequest $request): JsonResponse
    {
        return $this->create($request);
    }

    public function amend(StoreObservationRequest $request, string $id): JsonResponse
    {
        return $this->correct($request, $id);
    }

    protected function entry(): ClinicalEntry
    {
        return new Observation;
    }

    protected function resource(): string
    {
        return ObservationResource::class;
    }
}
