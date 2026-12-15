<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthProfiles\Queries;

use App\Modules\Clinical\Allergies\Models\Allergy;
use App\Modules\Clinical\Diagnoses\Models\Diagnosis;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalStatus;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\PersonalHealth\HealthProfiles\Enums\HealthSection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Picks what matters today: active allergies and diagnoses, the latest value of each observation,
 * and the recent visits and test reports.
 */
final class HealthSummaryQuery
{
    /**
     * @param  Builder<PatientRecord>  $records  The records to choose from, already limited to what the reader may open.
     * @return Builder<PatientRecord>
     */
    public function section(Builder $records, HealthSection $section): Builder
    {
        $query = $records->clone()->current()->where('patient_records.record_kind', $section->kind());

        return match ($section) {
            HealthSection::Allergies => $query->whereIn('patient_records.id', Allergy::query()->where('clinical_status', ClinicalStatus::Active)->select('record_id')),
            HealthSection::Diagnoses => $query->whereIn('patient_records.id', Diagnosis::query()->where('clinical_status', ClinicalStatus::Active)->select('record_id')),
            HealthSection::Observations => $this->latestOfEach($query),
            HealthSection::Encounters, HealthSection::Reports => $query,
        };
    }

    /**
     * Observations are the same when they share a code, or the same words when they have no code.
     *
     * @param  Builder<PatientRecord>  $observations
     * @return Builder<PatientRecord>
     */
    private function latestOfEach(Builder $observations): Builder
    {
        $ranked = $observations->clone()->without(['patient', 'workspace', 'author'])
            ->join('observations', 'observations.record_id', '=', 'patient_records.id')->select('patient_records.id')
            ->selectRaw("row_number() over (partition by coalesce(observations.code_system, ''), coalesce(observations.code, lower(observations.display)) order by patient_records.event_at desc, patient_records.id) as recency");

        return $observations->whereIn('patient_records.id', DB::query()->fromSub($ranked, 'ranked')->where('recency', 1)->select('id'));
    }
}
