<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthTimeline\Services;

use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Clinical\PatientRecords\Services\ClinicalRecordAccessLog;
use App\Modules\Clinical\PatientRecords\Services\ClinicalRecordContents;
use App\Modules\HealthcareNetwork\Patients\Queries\PatientQuery;
use App\Modules\PersonalHealth\HealthTimeline\Queries\HealthTimelineQuery;
use App\Modules\PersonalHealth\HealthTimeline\Requests\HealthTimelineRequest;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/** One page of the timeline with its content. The graph draws the same page. */
final class HealthTimelineService
{
    public function __construct(
        private PatientQuery $patients,
        private HealthTimelineQuery $timeline,
        private ClinicalRecordContents $contents,
        private ClinicalRecordAccessLog $log,
    ) {}

    /**
     * @return LengthAwarePaginator<int, PatientRecord>
     */
    public function page(HealthTimelineRequest $request, string $patientId): LengthAwarePaginator
    {
        $patient = $this->patients->sharingWith($request->user(), $patientId);
        $page = $this->timeline->paginate($request->user(), $patient, $request);
        $this->contents->load($page->items());
        $this->log->opened($request, $page->items());

        return $page;
    }
}
