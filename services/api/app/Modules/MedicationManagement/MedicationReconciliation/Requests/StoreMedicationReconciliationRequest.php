<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationReconciliation\Requests;

use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Clinical\PatientRecords\Requests\ClinicalEntryRequest;
use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\MedicationManagement\MedicationReconciliation\Enums\ReconciliationPoint;
use App\Modules\MedicationManagement\MedicationReconciliation\Models\MedicationReconciliation;
use App\Modules\MedicationManagement\MedicationReconciliation\Models\MedicationReconciliationItem;
use App\Modules\MedicationManagement\Prescriptions\Models\PrescriptionItem;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** For a new list and for a correction. Completing it is a separate step. */
final class StoreMedicationReconciliationRequest extends ClinicalEntryRequest
{
    private const array ITEM_COLUMNS = ['prescriptionItemId' => 'prescription_item_id', 'medicationName' => 'medication_name', 'doseText' => 'dose_text',
        'source' => 'source', 'decision' => 'decision', 'reason' => 'reason'];

    /** The reviewer is the professional who wrote it first. */
    public function attributesToSave(): array
    {
        $attributes = parent::attributesToSave();
        if ($this->amending()) {
            return $attributes;
        }
        $reviewer = app(ProviderAccess::class)->professional($this->actor());
        abort_if($reviewer === null, 403, 'Only a licensed professional can review medicines.');

        return [...$attributes, 'reviewer_id' => $reviewer->id];
    }

    public function checkAgainst(PatientRecord $record, ?ClinicalEntry $current): void
    {
        parent::checkAgainst($record, $current);
        $lines = array_filter(array_column($this->validated('items') ?? [], 'prescriptionItemId'));
        $readable = app(ConsentEvaluationService::class)->readable($this->actor())->where('patient_records.patient_id', $record->patient_id)->select('patient_records.id');
        $known = PrescriptionItem::query()->whereKey($lines)->whereHas('prescription', fn ($q) => $q->whereIn('record_id', $readable))->count();
        if ($known !== count(array_unique($lines))) {
            throw ValidationException::withMessages(['items' => ['A prescription line is not of this patient.']]);
        }
    }

    public function saveLinks(ClinicalEntry $entry): void
    {
        if (! $entry instanceof MedicationReconciliation || ! $this->has('items')) {
            return;
        }
        $entry->items()->delete();
        foreach ($this->validated('items') as $item) {
            $line = [];
            foreach (self::ITEM_COLUMNS as $field => $column) {
                $line[$column] = $item[$field] ?? null;
            }
            $entry->items()->create($line);
        }
        $entry->load('items');
    }

    protected function contentRules(): array
    {
        return [
            'encounterId' => ['sometimes', 'nullable', 'uuid'],
            'point' => [$this->need(), 'required', Rule::enum(ReconciliationPoint::class)],
            // Empty when the patient takes nothing.
            'items' => [$this->amending() ? 'sometimes' : 'bail', 'present', 'list', 'max:100'],
            'items.*.prescriptionItemId' => ['required_if:items.*.source,prescription', 'nullable', 'uuid'],
            'items.*.medicationName' => ['required', 'string', 'max:255'],
            'items.*.doseText' => ['sometimes', 'nullable', 'string', 'max:255'],
            'items.*.source' => ['required', Rule::in(MedicationReconciliationItem::SOURCES)],
            'items.*.decision' => ['required', Rule::in(MedicationReconciliationItem::DECISIONS)],
            'items.*.reason' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ];
    }

    protected function columns(): array
    {
        return ['encounterId' => 'encounter_id', 'point' => 'point'];
    }

    protected function linkFields(): array
    {
        return ['items'];
    }
}
