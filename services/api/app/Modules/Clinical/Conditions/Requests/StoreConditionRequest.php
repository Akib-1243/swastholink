<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Conditions\Requests;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalStatus;
use App\Modules\Clinical\PatientRecords\Requests\ClinicalEntryRequest;
use Illuminate\Validation\Rule;

/** For a new entry and for a correction. */
final class StoreConditionRequest extends ClinicalEntryRequest
{
    protected function contentRules(): array
    {
        return [
            'encounterId' => ['sometimes', 'nullable', 'uuid'],
            ...$this->codeRules('codingSystem', ['icd-10', 'icd-11', 'snomed-ct']),
            'display' => [$this->need(), 'required', 'string', 'max:255'],
            'clinicalStatus' => [$this->need(), 'required', Rule::enum(ClinicalStatus::class)],
            'onsetDate' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
            'note' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ];
    }

    protected function columns(): array
    {
        return [
            'encounterId' => 'encounter_id',
            'codingSystem' => 'coding_system',
            'code' => 'code',
            'display' => 'display',
            'clinicalStatus' => 'clinical_status',
            'onsetDate' => 'onset_date',
            'note' => 'note',
        ];
    }
}
