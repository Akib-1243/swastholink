<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthTimeline\Queries;

use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Clinical\PatientRecords\Queries\LongitudinalClinicalRecordQuery;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\PersonalHealth\HealthTimeline\Requests\HealthTimelineRequest;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use App\Shared\Http\Timestamp;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/** What happened to one patient, newest event first. The time is when it happened, not when it was written. */
final class HealthTimelineQuery
{
    public function __construct(private LongitudinalClinicalRecordQuery $records) {}

    /**
     * @return LengthAwarePaginator<int, PatientRecord>
     */
    public function paginate(User $user, Patient $patient, HealthTimelineRequest $request): LengthAwarePaginator
    {
        return $this->records->readableBy($user)->current()->where('patient_records.patient_id', $patient->id)
            ->when($request->validated('recordKind'), fn ($q, $kind) => $q->where('record_kind', $kind))
            ->when(Timestamp::from($request, 'from'), fn ($q, $from) => $q->where('event_at', '>=', $from))
            ->when(Timestamp::from($request, 'to'), fn ($q, $to) => $q->where('event_at', '<=', $to))
            ->orderByDesc('event_at')->orderBy('id')->paginate(Page::size($request));
    }
}
