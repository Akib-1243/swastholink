<?php

declare(strict_types=1);

namespace App\Modules\Clinical\PatientRecords\Requests;

use App\Modules\Clinical\PatientRecords\Models\ClinicalRecordAmendment;
use App\Shared\Http\Timestamp;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Corrects the time of the event, or marks the whole record as entered in error. */
final class AmendClinicalRecordRequest extends FormRequest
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
            'eventAt' => ['required_without:enteredInError', 'prohibits:enteredInError', ...Timestamp::RULES, 'after:1900-01-01', 'before_or_equal:+5 minutes'],
            'enteredInError' => ['sometimes', 'accepted'],
            'version' => ['required', 'integer', 'min:1'],
        ];
    }
}
