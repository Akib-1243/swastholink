<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Procedures\Requests;

use App\Modules\Clinical\PatientRecords\Requests\ClinicalEntryRequest;
use App\Modules\Clinical\Procedures\Enums\ProcedureStatus;
use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;

/** For a new entry and for a correction. */
final class StoreProcedureRequest extends ClinicalEntryRequest
{
    public function attributesToSave(): array
    {
        $attributes = parent::attributesToSave();

        return $this->has('performedAt') ? [...$attributes, 'performed_at' => Timestamp::from($this, 'performedAt')] : $attributes;
    }

    protected function contentRules(): array
    {
        return [
            'encounterId' => ['sometimes', 'nullable', 'uuid'],
            ...$this->codeRules('codeSystem', ['snomed-ct', 'icd-10-pcs']),
            'display' => [$this->need(), 'required', 'string', 'max:255'],
            'performedAt' => [$this->need(), 'required', ...Timestamp::RULES, 'after:1900-01-01', 'before_or_equal:+5 minutes'],
            // Left out when the person who did it has no account here.
            'performedBy' => ['sometimes', 'nullable', 'uuid', Rule::exists('professionals', 'id')],
            'outcome' => ['sometimes', 'nullable', 'string', 'max:5000'],
            'status' => [$this->need(), 'required', Rule::enum(ProcedureStatus::class)],
        ];
    }

    protected function columns(): array
    {
        return ['encounterId' => 'encounter_id', 'codeSystem' => 'code_system', 'code' => 'code', 'display' => 'display',
            'performedAt' => 'performed_at', 'performedBy' => 'performed_by', 'outcome' => 'outcome', 'status' => 'status'];
    }
}
