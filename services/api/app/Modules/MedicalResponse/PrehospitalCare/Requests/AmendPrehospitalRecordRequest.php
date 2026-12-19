<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\PrehospitalCare\Requests;

use App\Modules\Clinical\PatientRecords\Models\ClinicalRecordAmendment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * A correction to a prehospital record. `version` is the version of the
 * patient record behind it, as with every clinical amendment.
 */
final class AmendPrehospitalRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'reasonCode' => ['required', Rule::in(ClinicalRecordAmendment::REASONS)],
            'enteredInError' => ['sometimes', 'accepted'],
            'findings' => ['sometimes', 'nullable', 'string', 'max:10000', 'prohibits:enteredInError'],
            'treatment' => ['sometimes', 'nullable', 'string', 'max:10000', 'prohibits:enteredInError'],
            'version' => ['required', 'integer', 'min:1'],
        ];
    }
}
