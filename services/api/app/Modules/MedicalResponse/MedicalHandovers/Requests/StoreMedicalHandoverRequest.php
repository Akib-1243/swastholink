<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\MedicalHandovers\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a medical handover. */
final class StoreMedicalHandoverRequest extends FormRequest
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
            'transferId' => ['sometimes', 'nullable', 'uuid', Rule::exists('medical_transfers', 'id')],
            'responseId' => ['sometimes', 'nullable', 'uuid', Rule::exists('active_responses', 'id')],
            'summaryRecordId' => ['sometimes', 'nullable', 'uuid', Rule::exists('patient_records', 'id')],
            'documentId' => ['sometimes', 'nullable', 'uuid', Rule::exists('documents', 'id')],
            'offeredAt' => ['sometimes', 'nullable', ...Timestamp::RULES],
        ];
    }
}
