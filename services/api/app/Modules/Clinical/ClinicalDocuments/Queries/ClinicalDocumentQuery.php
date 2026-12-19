<?php

declare(strict_types=1);

namespace App\Modules\Clinical\ClinicalDocuments\Queries;

use App\Modules\Clinical\ClinicalDocuments\Models\ClinicalDocument;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordStatus;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/**
 * The filed documents a person may read: those in their own records, or in
 * records a patient lets them read. A record entered in error is left out.
 */
final class ClinicalDocumentQuery
{
    public function __construct(private ConsentEvaluationService $consents) {}

    /**
     * @return Builder<ClinicalDocument>
     */
    public function readable(User $user, ?string $workspaceId = null): Builder
    {
        return ClinicalDocument::query()->select('document_records.*')->with(['document', 'record'])
            ->join('patient_records', 'patient_records.id', '=', 'document_records.record_id')
            ->whereIn('document_records.record_id', $this->consents->readable($user, $workspaceId)->select('patient_records.id'))
            ->where('patient_records.status', '!=', ClinicalRecordStatus::EnteredInError);
    }

    /**
     * Newest first.
     *
     * @return LengthAwarePaginator<int, ClinicalDocument>
     */
    public function paginate(User $user, ?string $workspaceId, ?string $patientId, int $perPage): LengthAwarePaginator
    {
        return $this->readable($user, $workspaceId)
            ->when($patientId, fn ($query, $id) => $query->where('patient_records.patient_id', $id))
            ->orderByDesc('patient_records.event_at')->orderBy('document_records.id')->paginate($perPage);
    }
}
