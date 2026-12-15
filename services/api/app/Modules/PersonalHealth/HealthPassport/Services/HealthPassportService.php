<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthPassport\Services;

use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\PersonalHealth\HealthPassport\Models\HealthPassport;
use App\Modules\PersonalHealth\HealthProfiles\Enums\HealthSection;
use App\Modules\PersonalHealth\HealthProfiles\Queries\HealthSummaryQuery;

final class HealthPassportService
{
    public function __construct(private HealthSummaryQuery $summary) {}

    /**
     * Replaces the patient's passport with today's summary. Call inside a transaction.
     *
     * @param  list<HealthSection>  $sections
     */
    public function generate(Patient $patient, array $sections): HealthPassport
    {
        Patient::query()->whereKey($patient->id)->lockForUpdate()->sole();
        $passport = HealthPassport::query()->updateOrCreate(['patient_id' => $patient->id], ['sections' => $sections, 'generated_at' => now()]);
        $passport->records()->delete();

        $rows = [];
        foreach ($this->versions($patient, $sections) as $recordId => $version) {
            $rows[] = ['record_id' => $recordId, 'record_version' => $version];
        }
        $passport->records()->createMany($rows);

        return $passport;
    }

    /** True when a new passport would be different: something was added, corrected or is no longer active. */
    public function isOutdated(HealthPassport $passport, Patient $patient): bool
    {
        $stored = $passport->records()->pluck('record_version', 'record_id')->all();
        $current = $this->versions($patient, $passport->sections->values()->all());
        ksort($stored);
        ksort($current);

        return $stored !== $current;
    }

    /**
     * @param  list<HealthSection>  $sections
     * @return array<string, int> Record id => version
     */
    private function versions(Patient $patient, array $sections): array
    {
        $records = PatientRecord::query()->where('patient_records.patient_id', $patient->id);
        $versions = [];
        foreach ($sections as $section) {
            $versions += $this->summary->section($records, $section)
                ->orderByDesc('patient_records.event_at')->orderBy('patient_records.id')->limit($section->limit())
                ->pluck('version', 'id')->all();
        }

        return $versions;
    }
}
