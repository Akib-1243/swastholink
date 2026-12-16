<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationSafety\Queries;

use App\Modules\MedicationManagement\MedicationSafety\Models\MedicationSafetyReview;
use App\Modules\MedicationManagement\Prescriptions\Queries\PrescriptionWorkQuery;
use Illuminate\Database\Eloquent\Builder;

/**
 * @extends PrescriptionWorkQuery<MedicationSafetyReview>
 */
final class MedicationSafetyReviewQuery extends PrescriptionWorkQuery
{
    protected const bool PATIENT_READS = false;

    protected function records(): Builder
    {
        return MedicationSafetyReview::query()->select('medication_safety_reviews.*')->with(['prescription.record', 'reviewer.professional'])
            ->join('prescriptions', 'prescriptions.id', '=', 'medication_safety_reviews.prescription_id')
            ->join('patient_records', 'patient_records.id', '=', 'prescriptions.record_id');
    }
}
