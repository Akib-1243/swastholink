<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\Prescriptions\Services;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordStatus;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\MedicationManagement\Prescriptions\Models\Prescription;
use App\Modules\MedicationManagement\Prescriptions\Models\PrescriptionItem;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;
use Illuminate\Support\Facades\DB;

/** Finds a prescription line for other modules, and decides who may work on it. */
final class PrescriptionAccess
{
    private const array USES = ['medication_dispenses', 'medication_administrations', 'medication_reconciliation_items', 'medication_safety_reviews', 'refill_requests', 'medication_support_tasks'];

    public function __construct(private ConsentEvaluationService $consents) {}

    public function item(User $user, string $itemId): PrescriptionItem
    {
        return PrescriptionItem::query()->with('prescription.record')
            ->whereHas('prescription', fn ($q) => $q->whereIn('record_id', $this->consents->readable($user)->select('patient_records.id')))->findOrFail($itemId);
    }

    public function prescription(User $user, string $id): Prescription
    {
        return Prescription::query()->with('record')->whereIn('record_id', $this->consents->readable($user)->select('patient_records.id'))->findOrFail($id);
    }

    /** Holds the record, so nobody cancels or corrects the prescription meanwhile. Call inside a transaction. */
    public function lockUsable(Prescription $prescription): PatientRecord
    {
        $record = PatientRecord::query()->whereKey($prescription->record_id)->lockForUpdate()->sole();
        $prescription->refresh();
        abort_if($prescription->cancelled || $record->status === ClinicalRecordStatus::EnteredInError, 409, 'This prescription is no longer in use.');
        abort_if($prescription->valid_until !== null && $prescription->valid_until->toDateString() < now('Asia/Dhaka')->toDateString(), 409, 'This prescription has expired.');

        return $record;
    }

    /** The workspace that wrote it, while the patient still allows this. */
    public function authorizeClinician(User $user, PatientRecord $record): void
    {
        abort_unless($this->consents->mayWrite($user, $record->patient_id, $record->workspace_id, ClinicalRecordKind::Prescription, $record->id), 403,
            'Only the workspace that wrote this prescription can do this.');
    }

    /** Once something was done with a line, the lines stay as they are. */
    public function used(Prescription $prescription): bool
    {
        $items = $prescription->items->modelKeys();
        foreach (self::USES as $table) {
            if (DB::table($table)->whereIn('prescription_item_id', $items)->exists()) {
                return true;
            }
        }

        return false;
    }
}
