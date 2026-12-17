<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Immunizations\Requests;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalStatus;
use App\Modules\Clinical\PatientRecords\Requests\ClinicalEntryRequest;
use Illuminate\Validation\Rule;

/** For a new entry and for a correction. */
final class StoreImmunizationRequest extends ClinicalEntryRequest
{
    protected function contentRules(): array
    {
        return [
            'encounterId' => ['sometimes', 'nullable', 'uuid'],
            ...$this->codeRules('codingSystem', ['cpt', 'icd-10', 'snomed-ct']),
            'display' => [$this->need(), 'required', 'string', 'max:255'],
            'clinicalStatus' => [$this->need(), 'required', Rule::enum(ClinicalStatus::class)],
            'lotNumber' => ['sometimes', 'nullable', 'string', 'max:64'],
            'manufacturer' => ['sometimes', 'nullable', 'string', 'max:128'],
            'site' => ['sometimes', 'nullable', 'string', 'max:64'],
            'route' => ['sometimes', 'nullable', 'string', 'max:64'],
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
            'lotNumber' => 'lot_number',
            'manufacturer' => 'manufacturer',
            'site' => 'site',
            'route' => 'route',
        ];
    }
}
