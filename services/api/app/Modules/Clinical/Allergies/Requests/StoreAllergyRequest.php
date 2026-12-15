<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Allergies\Requests;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalStatus;
use App\Modules\Clinical\PatientRecords\Requests\ClinicalEntryRequest;
use Illuminate\Validation\Rule;

/** For a new entry and for a correction. */
final class StoreAllergyRequest extends ClinicalEntryRequest
{
    protected function contentRules(): array
    {
        return [
            'substance' => [$this->need(), 'required', 'string', 'max:255'],
            'reaction' => ['sometimes', 'nullable', 'string', 'max:500'],
            'criticality' => ['sometimes', 'nullable', 'in:low,high,unable_to_assess'],
            'clinicalStatus' => [$this->need(), 'required', Rule::enum(ClinicalStatus::class)],
        ];
    }

    protected function columns(): array
    {
        return ['substance' => 'substance', 'reaction' => 'reaction', 'criticality' => 'criticality', 'clinicalStatus' => 'clinical_status'];
    }
}
