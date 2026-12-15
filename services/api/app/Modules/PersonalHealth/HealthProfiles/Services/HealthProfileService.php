<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthProfiles\Services;

use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Clinical\PatientRecords\Services\ClinicalRecordAccessLog;
use App\Modules\Clinical\PatientRecords\Services\ClinicalRecordContents;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\PersonalHealth\HealthProfiles\Enums\HealthSection;
use App\Modules\PersonalHealth\HealthTimeline\Resources\HealthRecordResource;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/** Prepares one section of a profile or passport for the reader, and logs what was opened. */
final class HealthProfileService
{
    public function __construct(
        private ConsentEvaluationService $consents,
        private ClinicalRecordContents $contents,
        private ClinicalRecordAccessLog $log,
    ) {}

    /**
     * `complete` is false when the reader may not open every record of this kind. An empty section
     * that is not complete must never be read as "the patient has none".
     *
     * @param  Builder<PatientRecord>  $records  The records of this section.
     * @return array{complete: bool, total: int, items: list<array<string, mixed>>}
     */
    public function section(Request $request, User $reader, Patient $patient, HealthSection $section, Builder $records): array
    {
        $total = $records->clone()->count();
        $shown = $records->orderByDesc('patient_records.event_at')->orderBy('patient_records.id')->limit($section->limit())->get();
        $this->contents->load($shown);
        $this->log->opened($request, $shown);

        return [
            'complete' => $this->consents->readsWhole($reader, $patient, $section->kind()),
            'total' => $total,
            'items' => array_values(HealthRecordResource::collection($shown)->resolve($request)),
        ];
    }
}
