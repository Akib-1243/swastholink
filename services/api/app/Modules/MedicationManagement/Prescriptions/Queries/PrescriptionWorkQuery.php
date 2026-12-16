<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\Prescriptions\Queries;

use App\Modules\CareDelivery\CareEpisodes\Models\CareRecord;
use App\Modules\CareDelivery\CareEpisodes\Queries\CareRecordQuery;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Whoever may read a prescription may read the work on it.
 *
 * @template TRecord of CareRecord
 *
 * @extends CareRecordQuery<TRecord>
 */
abstract class PrescriptionWorkQuery extends CareRecordQuery
{
    protected const string PATIENT = 'patient_records.patient_id';

    protected const string WORKSPACE = 'patient_records.workspace_id';

    public function visibleTo(User $user): Builder
    {
        return $this->records()->whereIn('patient_records.id', $this->consents->readable($user)->select('patient_records.id'))
            ->when(! static::PATIENT_READS, fn ($q) => $q->whereNotIn(static::PATIENT, Patient::query()->where('user_id', $user->id)->select('id')));
    }

    protected function links(Model $record): array
    {
        return ['prescriptionId' => 'prescriptions.id'];
    }
}
