<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEpisodes\Queries;

use App\Modules\CareDelivery\CareEpisodes\Models\CareRecord;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * The care records a user may read: the patient's own, and those of a workspace the user works in
 * while the patient's consent for care plans allows it.
 *
 * @template TRecord of CareRecord
 */
abstract class CareRecordQuery
{
    protected const string PATIENT = 'care_episodes.patient_id';

    protected const string WORKSPACE = 'care_episodes.workspace_id';

    /** The consent that opens these records. */
    protected const ClinicalRecordKind KIND = ClinicalRecordKind::CarePlan;

    /** Notes between staff, such as an escalation, are not shown to the patient. */
    protected const bool PATIENT_READS = true;

    public function __construct(protected ConsentEvaluationService $consents) {}

    /**
     * All records, joined with the table that holds the patient and the workspace.
     *
     * @return Builder<TRecord>
     */
    abstract protected function records(): Builder;

    /**
     * @return Builder<TRecord>
     */
    public function visibleTo(User $user): Builder
    {
        return $this->records()->where(fn ($q) => $q
            ->whereExists($this->consents->sharing($user, static::KIND, static::PATIENT, static::WORKSPACE))
            ->when(static::PATIENT_READS, fn ($own) => $own
                ->orWhereIn(static::PATIENT, Patient::query()->where('user_id', $user->id)->select('id'))));
    }

    /**
     * What a list can be narrowed to besides the patient and the workspace.
     *
     * @return array<string, list<string>>
     */
    public function linkRules(Model $record): array
    {
        return array_fill_keys(array_keys($this->links($record)), ['sometimes', 'nullable', 'uuid']);
    }

    /**
     * Request name => column.
     *
     * @return array<string, string>
     */
    protected function links(Model $record): array
    {
        return $record->isFillable('episode_id') ? ['episodeId' => "{$record->getTable()}.episode_id"] : [];
    }

    /**
     * @param  array<string, string|null>  $filters  `workspaceId`, `patientId`, `status` and the names in links()
     * @return LengthAwarePaginator<int, TRecord>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        $query = $this->visibleTo($user);
        $table = $query->getModel()->getTable();
        foreach ($this->links($query->getModel()) as $name => $column) {
            $query->when($filters[$name] ?? null, fn ($q, $id) => $q->where($column, $id));
        }

        return $query
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->where(static::WORKSPACE, $id))
            ->when($filters['patientId'] ?? null, fn ($q, $id) => $q->where(static::PATIENT, $id))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where("{$table}.status", $status))
            ->orderByDesc("{$table}.created_at")->orderBy("{$table}.id")->paginate($perPage);
    }
}
