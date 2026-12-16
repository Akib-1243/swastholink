<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Immunizations\Controllers;

use App\Modules\Clinical\Immunizations\Models\Immunization;
use App\Modules\Clinical\Immunizations\Requests\StoreImmunizationRequest;
use App\Modules\Clinical\Immunizations\Resources\ImmunizationResource;
use App\Modules\Clinical\PatientRecords\Controllers\ClinicalEntryController;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use Illuminate\Http\JsonResponse;

final class ImmunizationController extends ClinicalEntryController
{
    public function store(StoreImmunizationRequest $request): JsonResponse
    {
        return $this->create($request);
    }

    public function amend(StoreImmunizationRequest $request, string $id): JsonResponse
    {
        return $this->correct($request, $id);
    }

    protected function entry(): ClinicalEntry
    {
        return new Immunization;
    }

    protected function resource(): string
    {
        return ImmunizationResource::class;
    }
}
