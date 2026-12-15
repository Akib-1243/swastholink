<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Observations\Requests;

use App\Modules\Clinical\PatientRecords\Requests\ClinicalEntryRequest;

/** For a new entry and for a correction. */
final class StoreObservationRequest extends ClinicalEntryRequest
{
    public function attributesToSave(): array
    {
        $attributes = parent::attributesToSave();
        if ($this->hasAny(['valueKind', 'code'])) {
            // The laboratory's flag, range and answer code belong to the value or test that is replaced.
            $attributes = [...$attributes, 'value_code_system' => null, 'value_code' => null, 'interpretation' => null, 'reference_range' => null];
        }
        if (! $this->has('valueKind')) {
            return $attributes;
        }
        $kind = $this->validated('valueKind');
        $value = $this->validated('value');
        $unitCode = $this->validated('unitCode');

        return [
            ...$attributes,
            'value_numeric' => $kind === 'numeric' ? (string) $value : null,
            'value_text' => $kind === 'text' ? $value : null,
            'value_boolean' => $kind === 'boolean' ? $value : null,
            'unit' => $this->validated('unit'),
            'unit_system' => $unitCode === null ? null : 'ucum',
            'unit_code' => $unitCode,
        ];
    }

    protected function contentRules(): array
    {
        // The kind, value and unit describe one measurement, so a correction sends them together.
        return [
            'encounterId' => ['sometimes', 'nullable', 'uuid'],
            ...$this->codeRules('codeSystem', ['loinc', 'snomed-ct']),
            'display' => [$this->need(), 'required', 'string', 'max:255'],
            'valueKind' => [$this->amending() ? 'required_with:value,unit,unitCode' : 'required', 'in:numeric,text,boolean'],
            'value' => [$this->amending() ? 'required_with:valueKind' : 'required', ...match ($this->input('valueKind')) {
                'numeric' => ['regex:/^-?\d{1,10}(\.\d{1,6})?$/D'],
                'boolean' => ['boolean:strict'],
                default => ['string', 'max:1000'],
            }],
            'unit' => ['nullable', 'prohibited_unless:valueKind,numeric', 'string', 'max:64'],
            // UCUM is the only unit system accepted.
            'unitCode' => ['nullable', 'prohibited_unless:valueKind,numeric', 'string', 'max:64'],
        ];
    }

    protected function columns(): array
    {
        return ['encounterId' => 'encounter_id', 'codeSystem' => 'code_system', 'code' => 'code', 'display' => 'display', 'valueKind' => 'value_kind'];
    }
}
