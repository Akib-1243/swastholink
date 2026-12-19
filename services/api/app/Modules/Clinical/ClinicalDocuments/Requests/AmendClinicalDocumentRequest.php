<?php

declare(strict_types=1);

namespace App\Modules\Clinical\ClinicalDocuments\Requests;

use App\Modules\Clinical\PatientRecords\Models\ClinicalRecordAmendment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Replaces the filed document, or marks the filing entered in error.
 * `version` is the version of the patient record, as with every amendment.
 */
final class AmendClinicalDocumentRequest extends FormRequest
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
            'documentId' => ['required_without:enteredInError', 'prohibits:enteredInError', 'uuid', Rule::exists('documents', 'id')],
            'enteredInError' => ['sometimes', 'accepted'],
            'version' => ['required', 'integer', 'min:1'],
        ];
    }
}
