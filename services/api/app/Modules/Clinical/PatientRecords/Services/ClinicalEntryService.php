<?php

declare(strict_types=1);

namespace App\Modules\Clinical\PatientRecords\Services;

use App\Modules\Clinical\PatientRecords\Actions\AmendClinicalRecord;
use App\Modules\Clinical\PatientRecords\Actions\CreatePatientRecord;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordStatus;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Clinical\PatientRecords\Requests\ClinicalEntryRequest;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;
use App\Shared\Http\Timestamp;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\ValidationException;

/**
 * Lists, writes and corrects every kind of clinical entry in the same way.
 * Writing must be called inside a transaction.
 */
final class ClinicalEntryService
{
    public function __construct(
        private ConsentEvaluationService $consents,
        private CreatePatientRecord $createRecord,
        private AmendClinicalRecord $amendRecord,
    ) {}

    /**
     * Newest event first.
     *
     * @param  array<string, string|null>  $filters  Column => value
     * @return LengthAwarePaginator<int, ClinicalEntry>
     */
    public function paginate(User $user, ClinicalEntry $kind, array $filters, int $perPage): LengthAwarePaginator
    {
        $query = $this->readable($user, $kind, $filters['patient_records.workspace_id'] ?? null)->select("{$kind->getTable()}.*")
            ->join('patient_records', 'patient_records.id', '=', "{$kind->getTable()}.record_id");
        foreach (array_filter($filters) as $column => $value) {
            $query->where($column, $value);
        }

        return $query->orderByDesc('patient_records.event_at')->orderBy('patient_records.id')->paginate($perPage);
    }

    /**
     * @return Builder<covariant ClinicalEntry>
     */
    public function readable(User $user, ClinicalEntry $kind, ?string $workspaceId = null): Builder
    {
        return $kind->newQuery()->whereIn('record_id', $this->consents->readable($user, $workspaceId)->select('patient_records.id'))
            ->with(ClinicalEntry::SHOWN_WITH);
    }

    public function create(ClinicalEntryRequest $request, ClinicalEntry $entry): ClinicalEntry
    {
        $recordId = $request->validated('recordId');
        $record = is_string($recordId) ? $this->emptyRecord($request->actor(), $recordId, $entry) : $this->createRecord->handle(
            $request->actor(), (string) $request->validated('patientId'), (string) $request->validated('workspaceId'),
            $entry::kind(), Timestamp::from($request, 'eventAt') ?? now());

        return $this->persist($request, $entry, $record);
    }

    public function createForPatientAndWorkspace(ClinicalEntryRequest $request, ClinicalEntry $entry, string $patientId, string $workspaceId): ClinicalEntry
    {
        $record = $this->createRecord->handle(
            $request->actor(), $patientId, $workspaceId, $entry::kind(), Timestamp::from($request, 'eventAt') ?? now());

        return $this->persist($request, $entry, $record);
    }

    private function persist(ClinicalEntryRequest $request, ClinicalEntry $entry, PatientRecord $record): ClinicalEntry
    {
        $request->checkAgainst($record, null);
        $entry->fill($request->attributesToSave());
        $this->refuseRepeat($entry, $record);
        $entry->record()->associate($record);
        $entry->save();
        $request->saveLinks($entry);
        $record->forceFill(['has_content' => true])->save();

        return $entry;
    }

    /**
     * @param  callable(ClinicalEntry): array<string, mixed>  $describe  How the entry reads today, kept as history.
     */
    public function amend(ClinicalEntryRequest $request, ClinicalEntry $entry, callable $describe): void
    {
        // Locked before reading, so the history holds exactly what is replaced.
        $record = PatientRecord::query()->whereKey($entry->record_id)->lockForUpdate()->sole();
        $entry->refresh();
        $request->checkAgainst($record, $entry);

        $this->amendRecord->handle($request->actor(), $record, $request->integer('version'), (string) $request->validated('reasonCode'),
            Timestamp::from($request, 'eventAt'), $request->boolean('enteredInError'), $describe($entry));
        $entry->fill($request->attributesToSave())->save();
        $request->saveLinks($entry);
        $entry->setRelation('record', $record);
    }

    private function emptyRecord(User $author, string $recordId, ClinicalEntry $entry): PatientRecord
    {
        $record = PatientRecord::query()->whereKey($recordId)->where('authored_by', $author->id)->lockForUpdate()->firstOrFail();
        abort_unless($this->consents->mayWrite($author, $record->patient_id, $record->workspace_id, $record->record_kind, $record->id), 403, 'The patient has not allowed this.');
        if ($record->record_kind !== $entry::kind()) {
            throw ValidationException::withMessages(['recordId' => ["This record is for a different kind of entry: {$record->record_kind->value}."]]);
        }
        abort_if($record->has_content || $record->status === ClinicalRecordStatus::EnteredInError, 409, 'This record already has content.');

        return $record;
    }

    /** Several entries may share one moment, but two identical ones are a repeated request. */
    private function refuseRepeat(ClinicalEntry $entry, PatientRecord $record): void
    {
        Patient::query()->whereKey($record->patient_id)->lockForUpdate()->first();
        $content = [...array_fill_keys($entry->getFillable(), null), ...$entry->getAttributes()];
        $repeated = $entry->newQuery()->where($content)->whereHas('record', fn ($q) => $q
            ->where('patient_id', $record->patient_id)->where('workspace_id', $record->workspace_id)->where('authored_by', $record->authored_by)
            ->where('event_at', $record->event_at)->where('status', '!=', ClinicalRecordStatus::EnteredInError))->exists();
        abort_if($repeated, 409, 'You already recorded exactly this entry.');
    }
}
