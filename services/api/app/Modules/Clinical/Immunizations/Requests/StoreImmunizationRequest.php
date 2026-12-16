<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Immunizations\Requests;

use App\Modules\Clinical\Immunizations\Enums\ImmunizationStatus;
use App\Modules\Clinical\PatientRecords\Requests\ClinicalEntryRequest;
use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;

/** For a new entry and for a correction. */
final class StoreImmunizationRequest extends ClinicalEntryRequest
{
    private const string CODE = 'regex:/^[A-Za-z0-9.\-]+$/D';

    public function attributesToSave(): array
    {
        $attributes = parent::attributesToSave();

        return $this->has('administeredAt') ? [...$attributes, 'administered_at' => Timestamp::from($this, 'administeredAt')] : $attributes;
    }

    protected function contentRules(): array
    {
        return [
            'encounterId' => ['sometimes', 'nullable', 'uuid'],
            // A code means nothing without its system, so a correction sends both.
            'vaccineCodeSystem' => [$this->need(), 'required_with:vaccineCode', ...($this->amending() ? [] : ['required']), Rule::in(['cvx', 'snomed-ct', 'icd-11'])],
            'vaccineCode' => [$this->need(), 'required_with:vaccineCodeSystem', ...($this->amending() ? [] : ['required']), 'string', 'max:64', self::CODE],
            'display' => [$this->need(), 'required', 'string', 'max:255'],
            'doseNumber' => ['sometimes', 'nullable', 'integer', 'between:1,99'],
            'lotNumber' => ['sometimes', 'nullable', 'string', 'max:64'],
            // For a dose that was not given, the time this was decided.
            'administeredAt' => [$this->need(), 'required', ...Timestamp::RULES, 'after:1900-01-01', 'before_or_equal:+5 minutes'],
            'administeredBy' => ['sometimes', 'nullable', 'uuid', Rule::exists('professionals', 'id')],
            'siteCode' => ['sometimes', 'nullable', 'string', 'max:32', self::CODE],
            'routeCode' => ['sometimes', 'nullable', 'string', 'max:32', self::CODE],
            'status' => [$this->need(), 'required', Rule::enum(ImmunizationStatus::class)],
        ];
    }

    protected function columns(): array
    {
        return ['encounterId' => 'encounter_id', 'vaccineCodeSystem' => 'vaccine_code_system', 'vaccineCode' => 'vaccine_code',
            'display' => 'display', 'doseNumber' => 'dose_number', 'lotNumber' => 'lot_number', 'administeredAt' => 'administered_at',
            'administeredBy' => 'administered_by', 'siteCode' => 'site_code', 'routeCode' => 'route_code', 'status' => 'status'];
    }
}
