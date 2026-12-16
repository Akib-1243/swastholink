<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\Refills\Queries;

use App\Modules\MedicationManagement\Prescriptions\Queries\PrescriptionWorkQuery;
use App\Modules\MedicationManagement\Refills\Models\RefillRequest;
use Illuminate\Database\Eloquent\Builder;

/**
 * @extends PrescriptionWorkQuery<RefillRequest>
 */
final class RefillRequestQuery extends PrescriptionWorkQuery
{
    protected function records(): Builder
    {
        return RefillRequest::query()->select('refill_requests.*')->with('item.prescription.record')
            ->join('prescription_items', 'prescription_items.id', '=', 'refill_requests.prescription_item_id')
            ->join('prescriptions', 'prescriptions.id', '=', 'prescription_items.prescription_id')
            ->join('patient_records', 'patient_records.id', '=', 'prescriptions.record_id');
    }
}
