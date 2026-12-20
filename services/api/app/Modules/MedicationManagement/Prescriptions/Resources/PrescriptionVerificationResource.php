<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\Prescriptions\Resources;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordStatus;
use App\Modules\MedicationManagement\Prescriptions\Models\Prescription;
use App\Modules\MedicationManagement\Prescriptions\Models\PrescriptionItem;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * What a pharmacy sees when it verifies a prescription: whether it may still be dispensed, the lines, and how
 * much was already dispensed. Free-text instructions and the full record are not included.
 *
 * @mixin Prescription
 */
final class PrescriptionVerificationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Prescription $prescription */
        $prescription = $this->resource;
        $record = $prescription->record;
        $patient = $record?->patient;
        $workspace = $record?->workspace;

        $validity = match (true) {
            $record?->status === ClinicalRecordStatus::EnteredInError => 'entered_in_error',
            (bool) $prescription->cancelled => 'cancelled',
            $prescription->valid_until !== null && $prescription->valid_until->toDateString() < now('Asia/Dhaka')->toDateString() => 'expired',
            default => 'valid',
        };

        /** @var list<string> $itemIds */
        $itemIds = $prescription->items->modelKeys();
        $dispenses = DB::table('medication_dispenses')->whereIn('prescription_item_id', $itemIds);
        $lastDispensed = (clone $dispenses)->max('dispensed_at');

        return [
            'prescriptionId' => $prescription->id,
            'version' => $record?->version,
            'validity' => $validity,
            'validUntil' => $prescription->valid_until?->toDateString(),
            'issuedAt' => $record?->event_at?->toIso8601ZuluString(),
            'patient' => ['id' => $record?->patient_id, 'displayName' => $patient?->display_name],
            'prescriberWorkspace' => ['id' => $record?->workspace_id, 'name' => $workspace?->name],
            'items' => $prescription->items->map(fn (PrescriptionItem $line): array => [
                'id' => $line->id,
                'medicationName' => $line->medication_name,
                'doseText' => $line->dose_text,
                'frequencyText' => $line->frequency_text,
                'asNeeded' => (bool) $line->as_needed,
                'quantity' => $line->quantity === null ? null : (float) $line->quantity,
                'quantityUnit' => $line->quantity_unit,
                'refillsAllowed' => (int) $line->refills_allowed,
                'substitutionAllowed' => (bool) $line->substitution_allowed,
            ])->values()->all(),
            'dispenses' => [
                'count' => (clone $dispenses)->count(),
                'lastDispensedAt' => $lastDispensed === null ? null : Carbon::parse($lastDispensed)->toIso8601ZuluString(),
            ],
        ];
    }
}
