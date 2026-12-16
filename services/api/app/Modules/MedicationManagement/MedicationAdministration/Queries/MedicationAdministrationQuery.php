<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationAdministration\Queries;

use App\Modules\MedicationManagement\MedicationAdministration\Models\MedicationAdministration;
use App\Modules\MedicationManagement\Prescriptions\Queries\PrescriptionWorkQuery;
use Illuminate\Database\Eloquent\Builder;

/**
 * @extends PrescriptionWorkQuery<MedicationAdministration>
 */
final class MedicationAdministrationQuery extends PrescriptionWorkQuery
{
    protected function records(): Builder
    {
        return MedicationAdministration::query()->select('medication_administrations.*')->with(['item.prescription.record', 'administrator.professional'])
            ->join('prescription_items', 'prescription_items.id', '=', 'medication_administrations.prescription_item_id')
            ->join('prescriptions', 'prescriptions.id', '=', 'prescription_items.prescription_id')
            ->join('patient_records', 'patient_records.id', '=', 'prescriptions.record_id');
    }
}
