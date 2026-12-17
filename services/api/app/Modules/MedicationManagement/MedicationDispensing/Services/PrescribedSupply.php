<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationDispensing\Services;

use App\Modules\MedicationManagement\MedicationCatalog\Models\MedicationCatalog;
use App\Modules\MedicationManagement\MedicationDispensing\Enums\MedicationDispenseStatus;
use App\Modules\MedicationManagement\MedicationDispensing\Models\MedicationDispense;
use App\Modules\MedicationManagement\MedicationSafety\Enums\SafetyAlertSeverity;
use App\Modules\MedicationManagement\MedicationSafety\Enums\SafetyReviewStatus;
use App\Modules\MedicationManagement\MedicationSafety\Models\MedicationSafetyReview;
use App\Modules\MedicationManagement\Prescriptions\Models\PrescriptionItem;
use App\Modules\MedicationManagement\Refills\Models\RefillRequest;
use Illuminate\Validation\ValidationException;

/** Whether this medicine and amount fit the prescription line. The prescription is locked while this runs. */
final class PrescribedSupply
{
    public function check(PrescriptionItem $item, MedicationCatalog $medication, float $quantity): void
    {
        $prescribed = $item->medication;
        // A line without a listed medicine has only a name, so the pharmacist decides what it means.
        if ($prescribed !== null && $prescribed->id !== $medication->id && ! ($item->substitution_allowed && $prescribed->equals($medication))) {
            throw ValidationException::withMessages(['medicationId' => ['This is not the prescribed medicine.']]);
        }
        if ($item->quantity === null) {
            throw ValidationException::withMessages(['prescriptionItemId' => ['The prescription does not say how much to give. Ask the prescriber.']]);
        }
        abort_if(MedicationSafetyReview::query()->where('prescription_id', $item->prescription_id)->where('status', SafetyReviewStatus::Open)
            ->where('severity', SafetyAlertSeverity::Serious)->where(fn ($q) => $q->whereNull('prescription_item_id')->orWhere('prescription_item_id', $item->id))->exists(),
            409, 'A serious safety alert on this prescription is still open.');

        $given = (float) MedicationDispense::query()->where('prescription_item_id', $item->id)->where('status', MedicationDispenseStatus::Completed)->sum('quantity');
        $allowed = (float) $item->quantity * (1 + RefillRequest::approvedFor($item->id));
        abort_if(round($given + $quantity, 3) > round($allowed, 3), 409, 'This is more than the prescription allows.');
    }
}
