<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\Prescriptions\Controllers;

use App\Modules\Clinical\PatientRecords\Controllers\ClinicalEntryController;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use App\Modules\MedicationManagement\Prescriptions\Models\Prescription;
use App\Modules\MedicationManagement\Prescriptions\Requests\StorePrescriptionRequest;
use App\Modules\MedicationManagement\Prescriptions\Resources\PrescriptionResource;
use Illuminate\Http\JsonResponse;

final class PrescriptionController extends ClinicalEntryController
{
    public function store(StorePrescriptionRequest $request): JsonResponse
    {
        return $this->create($request);
    }

    public function amend(StorePrescriptionRequest $request, string $id): JsonResponse
    {
        return $this->correct($request, $id);
    }

    protected function entry(): ClinicalEntry
    {
        return new Prescription;
    }

    protected function resource(): string
    {
        return PrescriptionResource::class;
    }
}
