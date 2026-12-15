<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Diagnoses\Controllers;

use App\Modules\Clinical\Diagnoses\Models\Diagnosis;
use App\Modules\Clinical\Diagnoses\Requests\StoreDiagnosisRequest;
use App\Modules\Clinical\Diagnoses\Resources\DiagnosisResource;
use App\Modules\Clinical\PatientRecords\Controllers\ClinicalEntryController;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use Illuminate\Http\JsonResponse;

final class DiagnosisController extends ClinicalEntryController
{
    public function store(StoreDiagnosisRequest $request): JsonResponse
    {
        return $this->create($request);
    }

    public function amend(StoreDiagnosisRequest $request, string $id): JsonResponse
    {
        return $this->correct($request, $id);
    }

    protected function entry(): ClinicalEntry
    {
        return new Diagnosis;
    }

    protected function resource(): string
    {
        return DiagnosisResource::class;
    }
}
