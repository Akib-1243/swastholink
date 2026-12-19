<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\Prescriptions\Requests;

use App\Modules\Clinical\Encounters\Models\Encounter;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Clinical\PatientRecords\Requests\ClinicalEntryRequest;
use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\MedicationManagement\MedicationCatalog\Enums\MedicationStatus;
use App\Modules\MedicationManagement\MedicationCatalog\Models\MedicationCatalog;
use App\Modules\MedicationManagement\Prescriptions\Models\Prescription;
use App\Modules\MedicationManagement\Prescriptions\Services\PrescriptionAccess;
use Illuminate\Validation\ValidationException;

/** Send either the two texts, or `items`. With `items` the server writes the texts, so older pages still show them. */
final class StorePrescriptionRequest extends ClinicalEntryRequest
{
    private const array ITEM_COLUMNS = ['medicationId' => 'medication_id', 'medicationName' => 'medication_name', 'doseQuantity' => 'dose_quantity', 'doseUnit' => 'dose_unit',
        'doseText' => 'dose_text', 'routeCode' => 'route_code', 'frequencyText' => 'frequency_text', 'asNeeded' => 'as_needed', 'durationDays' => 'duration_days',
        'quantity' => 'quantity', 'quantityUnit' => 'quantity_unit', 'refillsAllowed' => 'refills_allowed', 'substitutionAllowed' => 'substitution_allowed', 'instructions' => 'instructions'];

    /** @var list<array<string, mixed>>|null */
    private ?array $lines = null;

    public function authorize(): bool
    {
        return parent::authorize() && app(ProviderAccess::class)->professional($this->actor()) !== null;
    }

    protected function contentRules(): array
    {
        if ($this->is('*/cancel')) {
            return ['cancelled' => ['required', 'accepted'], 'medication' => ['prohibited'], 'instructions' => ['prohibited'],
                'items' => ['prohibited'], 'validUntil' => ['prohibited'], 'eventAt' => ['prohibited']];
        }
        $text = $this->amending() ? ['sometimes', 'required', 'prohibits:items', 'string'] : ['bail', 'required_without:items', 'prohibits:items', 'string'];

        return [
            'encounterId' => [$this->amending() ? 'prohibited' : 'sometimes', 'nullable', 'uuid'],
            'medication' => [...$text, 'max:255'],
            'instructions' => [...$text, 'max:2000'],
            'validUntil' => ['sometimes', 'nullable', 'date_format:Y-m-d', 'after_or_equal:today'],
            'cancelled' => ['missing'],
            'items' => ['sometimes', 'required', 'list', 'max:20'],
            'items.*.medicationId' => ['sometimes', 'nullable', 'uuid'],
            'items.*.medicationName' => ['required_without:items.*.medicationId', 'nullable', 'string', 'max:255'],
            'items.*.doseQuantity' => ['sometimes', 'nullable', 'numeric', 'gt:0', 'max:100000', 'decimal:0,3'],
            'items.*.doseUnit' => ['required_with:items.*.doseQuantity', 'nullable', 'string', 'max:32'],
            'items.*.doseText' => ['required', 'string', 'max:255'],
            'items.*.routeCode' => ['sometimes', 'nullable', 'string', 'max:32'],
            'items.*.frequencyText' => ['required', 'string', 'max:255'],
            'items.*.asNeeded' => ['sometimes', 'boolean'],
            'items.*.durationDays' => ['sometimes', 'nullable', 'integer', 'between:1,3650'],
            // The whole amount for one supply. Without it a pharmacy cannot dispense the line.
            'items.*.quantity' => ['sometimes', 'nullable', 'numeric', 'gt:0', 'max:100000', 'decimal:0,3'],
            'items.*.quantityUnit' => ['required_with:items.*.quantity', 'nullable', 'string', 'max:32'],
            'items.*.refillsAllowed' => ['sometimes', 'integer', 'between:0,12'],
            'items.*.substitutionAllowed' => ['sometimes', 'boolean'],
            'items.*.instructions' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ];
    }

    protected function columns(): array
    {
        return $this->is('*/cancel') ? ['cancelled' => 'cancelled'] : [
            'encounterId' => 'encounter_id',
            'medication' => 'medication',
            'instructions' => 'instructions',
            'validUntil' => 'valid_until',
        ];
    }

    protected function linkFields(): array
    {
        return $this->is('*/cancel') ? [] : ['items'];
    }

    public function checkAgainst(PatientRecord $record, ?ClinicalEntry $current): void
    {
        abort_unless($record->authored_by === $this->actor()->id, 403);
        parent::checkAgainst($record, $current);
        if (! $current instanceof Prescription) {
            $encounterId = $this->validated('encounterId');
            if (is_string($encounterId)) {
                $encounter = Encounter::query()->findOrFail($encounterId);
                abort_if($encounter->ended_at === null, 409, 'Complete the encounter before issuing its prescription.');
            }

            return;
        }
        abort_if($current->cancelled, 409);
        if ($current->items->isNotEmpty() && $this->hasAny(['medication', 'instructions'])) {
            throw ValidationException::withMessages(['items' => ['This prescription has lines. Correct `items` instead.']]);
        }
        abort_if($this->has('items') && app(PrescriptionAccess::class)->used($current), 409, 'This prescription is already in use. Cancel it and write a new one.');
    }

    public function attributesToSave(): array
    {
        if ($this->is('*/cancel')) {
            return ['cancelled' => true];
        }
        $attributes = parent::attributesToSave();
        if (! $this->has('items')) {
            return $attributes;
        }
        $lines = $this->lines();

        return [
            ...$attributes,
            'medication' => mb_substr(implode('; ', array_column($lines, 'medication_name')), 0, 255),
            'instructions' => mb_substr(implode('; ', array_map(
                fn (array $line): string => "{$line['medication_name']}: {$line['dose_text']}, {$line['frequency_text']}", $lines)), 0, 2000),
        ];
    }

    public function saveLinks(ClinicalEntry $entry): void
    {
        if (! $entry instanceof Prescription || ! $this->has('items')) {
            return;
        }
        $entry->items()->delete();
        foreach ($this->lines() as $index => $line) {
            $entry->items()->create([...$line, 'position' => $index + 1]);
        }
        $entry->load('items');
    }

    /**
     * The lines as the table names them, with the medicine's name from the shared list.
     *
     * @return list<array<string, mixed>>
     */
    private function lines(): array
    {
        if ($this->lines !== null) {
            return $this->lines;
        }
        $items = array_values($this->validated('items'));
        $known = MedicationCatalog::query()->whereKey(array_filter(array_column($items, 'medicationId')))->where('status', MedicationStatus::Active)->get()->keyBy('id');
        $lines = [];
        foreach ($items as $index => $item) {
            $medication = isset($item['medicationId']) ? $known->get($item['medicationId']) : null;
            if (isset($item['medicationId']) && $medication === null) {
                throw ValidationException::withMessages(["items.{$index}.medicationId" => ['This medicine is not on the list.']]);
            }
            $line = [];
            foreach (self::ITEM_COLUMNS as $field => $column) {
                if (array_key_exists($field, $item)) {
                    $line[$column] = $item[$field];
                }
            }
            $lines[] = [...$line, 'medication_name' => $medication?->label() ?? $item['medicationName']];
        }

        return $this->lines = $lines;
    }
}
