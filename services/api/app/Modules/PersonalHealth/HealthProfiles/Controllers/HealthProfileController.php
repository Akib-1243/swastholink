<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthProfiles\Controllers;

use App\Modules\Clinical\PatientRecords\Queries\LongitudinalClinicalRecordQuery;
use App\Modules\HealthcareNetwork\Patients\Queries\PatientQuery;
use App\Modules\HealthcareNetwork\Patients\Resources\PatientResource;
use App\Modules\PersonalHealth\HealthProfiles\Enums\HealthSection;
use App\Modules\PersonalHealth\HealthProfiles\Queries\HealthSummaryQuery;
use App\Modules\PersonalHealth\HealthProfiles\Services\HealthProfileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Today's summary, worked out from the records on every request. Nothing is stored here. */
final class HealthProfileController
{
    public function show(Request $request, string $patientId, PatientQuery $patients, LongitudinalClinicalRecordQuery $records,
        HealthSummaryQuery $summary, HealthProfileService $profiles): JsonResponse
    {
        $reader = $request->user();
        $patient = $patients->sharingWith($reader, $patientId);
        $readable = $records->readableBy($reader)->where('patient_records.patient_id', $patient->id);

        $sections = [];
        foreach (HealthSection::cases() as $section) {
            $sections[$section->value] = $profiles->section($request, $reader, $patient, $section, $summary->section($readable, $section));
        }

        return response()->json(['patient' => (new PatientResource($patient))->resolve($request), 'sections' => $sections]);
    }
}
