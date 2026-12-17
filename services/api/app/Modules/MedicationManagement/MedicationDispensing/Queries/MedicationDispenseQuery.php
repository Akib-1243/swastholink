<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationDispensing\Queries;

use App\Modules\CareDelivery\CareEpisodes\Queries\CareRecordQuery;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\MedicationManagement\MedicationDispensing\Models\MedicationDispense;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @extends CareRecordQuery<MedicationDispense>
 */
final class MedicationDispenseQuery extends CareRecordQuery
{
    protected const string PATIENT = 'medication_dispenses.patient_id';

    protected const string WORKSPACE = 'medication_dispenses.workspace_id';

    protected const ClinicalRecordKind KIND = ClinicalRecordKind::Prescription;

    /** Also whoever may read the prescription, so the doctor sees what the patient received. */
    public function visibleTo(User $user): Builder
    {
        return $this->records()->where(fn ($q) => $q
            ->whereIn('medication_dispenses.id', parent::visibleTo($user)->select('medication_dispenses.id'))
            ->orWhereIn('prescriptions.record_id', $this->consents->readable($user)->select('patient_records.id')));
    }

    protected function records(): Builder
    {
        return MedicationDispense::query()->select('medication_dispenses.*')->with(['item.prescription.record', 'medication', 'batch', 'dispenser.professional'])
            ->leftJoin('prescription_items', 'prescription_items.id', '=', 'medication_dispenses.prescription_item_id')
            ->leftJoin('prescriptions', 'prescriptions.id', '=', 'prescription_items.prescription_id');
    }

    protected function links(Model $record): array
    {
        return ['prescriptionId' => 'prescriptions.id'];
    }
}
