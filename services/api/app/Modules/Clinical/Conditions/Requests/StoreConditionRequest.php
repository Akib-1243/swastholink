<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Conditions\Requests;

use App\Modules\Clinical\Conditions\Models\Condition;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalStatus;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Clinical\PatientRecords\Requests\ClinicalEntryRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** For a new entry and for a correction. */
final class StoreConditionRequest extends ClinicalEntryRequest
{
    public function checkAgainst(PatientRecord $record, ?ClinicalEntry $current): void
    {
        $after = ($current instanceof Condition ? clone $current : new Condition)->fill($this->attributesToSave());
        if ($after->resolved_on === null) {
            return;
        }
        if ($after->clinical_status !== ClinicalStatus::Resolved) {
            throw ValidationException::withMessages(['resolvedOn' => ['Only a resolved condition has an end date.']]);
        }
        if ($after->onset_on?->gt($after->resolved_on)) {
            throw ValidationException::withMessages(['resolvedOn' => ['A condition cannot end before it starts.']]);
        }
    }

    protected function contentRules(): array
    {
        return [
            ...$this->codeRules('codeSystem', ['icd-10', 'icd-11', 'snomed-ct']),
            'display' => [$this->need(), 'required', 'string', 'max:255'],
            'onsetOn' => ['sometimes', 'nullable', 'date_format:Y-m-d', 'after:1900-01-01', 'before_or_equal:tomorrow'],
            'resolvedOn' => ['sometimes', 'nullable', 'date_format:Y-m-d', 'after:1900-01-01', 'before_or_equal:tomorrow'],
            'clinicalStatus' => [$this->need(), 'required', Rule::enum(ClinicalStatus::class)],
        ];
    }

    protected function columns(): array
    {
        return ['codeSystem' => 'code_system', 'code' => 'code', 'display' => 'display', 'onsetOn' => 'onset_on',
            'resolvedOn' => 'resolved_on', 'clinicalStatus' => 'clinical_status'];
    }
}
