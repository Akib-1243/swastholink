<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthPassport\Controllers;

use App\Modules\Clinical\PatientRecords\Queries\LongitudinalClinicalRecordQuery;
use App\Modules\HealthcareNetwork\Patients\Queries\PatientQuery;
use App\Modules\HealthcareNetwork\Patients\Resources\PatientResource;
use App\Modules\PersonalHealth\HealthPassport\Models\HealthPassport;
use App\Modules\PersonalHealth\HealthPassport\Requests\GenerateHealthPassportRequest;
use App\Modules\PersonalHealth\HealthPassport\Services\HealthPassportService;
use App\Modules\PersonalHealth\HealthProfiles\Services\HealthProfileService;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class HealthPassportController
{
    public function __construct(
        private PatientQuery $patients,
        private LongitudinalClinicalRecordQuery $records,
        private HealthPassportService $passports,
        private HealthProfileService $profiles,
        private AuditService $audit,
    ) {}

    /** The chosen records as they read today, and only those the reader may open. */
    public function show(Request $request, string $patientId): JsonResponse
    {
        $reader = $request->user();
        $patient = $this->patients->sharingWith($reader, $patientId);
        $passport = HealthPassport::query()->where('patient_id', $patient->id)->first();
        abort_if($passport === null, 404, 'This patient has not made a health passport yet.');

        $sections = [];
        foreach ($passport->sections as $section) {
            $chosen = $this->records->readableBy($reader)->current()->where('patient_records.record_kind', $section->kind())
                ->whereIn('patient_records.id', $passport->records()->select('record_id'));
            $sections[$section->value] = $this->profiles->section($request, $reader, $patient, $section, $chosen);
        }

        return response()->json([
            'patient' => (new PatientResource($patient))->resolve($request),
            'generatedAt' => $passport->generated_at->toIso8601ZuluString(),
            'outdated' => $this->passports->isOutdated($passport, $patient),
            'sections' => $sections,
        ]);
    }

    public function generate(GenerateHealthPassportRequest $request, string $patientId): JsonResponse
    {
        $this->passports->generate($this->patients->sharingWith($request->user(), $patientId), $request->sections());
        $this->audit->record($request, 'health.passport.generate', 'patient', $patientId);

        return $this->show($request, $patientId);
    }
}
