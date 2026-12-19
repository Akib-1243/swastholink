<?php

declare(strict_types=1);

namespace App\Modules\Clinical\ClinicalDocuments\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Files a stored document of the patient into one of their records. */
final class StoreClinicalDocumentRequest extends FormRequest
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
            'documentId' => ['required', 'uuid', Rule::exists('documents', 'id')],
            'recordId' => ['required', 'uuid', Rule::exists('patient_records', 'id')],
        ];
    }
}
