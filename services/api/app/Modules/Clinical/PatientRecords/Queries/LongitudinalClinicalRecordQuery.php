<?php

declare(strict_types=1);

namespace App\Modules\Clinical\PatientRecords\Queries;

use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** A patient's history, newest first, limited to what the reader may open. */
final class LongitudinalClinicalRecordQuery
{
    public function __construct(private ConsentEvaluationService $consents) {}

    /**
     * @param  array{workspaceId?: string, patientId?: string|null, recordKind?: string|null}  $filters
     * @return LengthAwarePaginator<int, PatientRecord>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->consents->readable($user, $filters['workspaceId'] ?? null)->with(PatientRecord::SHOWN_WITH)
            ->when($filters['patientId'] ?? null, fn ($q, $id) => $q->where('patient_id', $id))
            ->when($filters['recordKind'] ?? null, fn ($q, $kind) => $q->where('record_kind', $kind))
            ->orderByDesc('event_at')->orderBy('id')->paginate($perPage);
    }

    /**
     * @return Builder<PatientRecord>
     */
    public function readableBy(User $user, ?string $workspaceId = null): Builder
    {
        return $this->consents->readable($user, $workspaceId)->with(PatientRecord::SHOWN_WITH);
    }
}
