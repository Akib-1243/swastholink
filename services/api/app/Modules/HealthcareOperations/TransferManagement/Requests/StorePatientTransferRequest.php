<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\TransferManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The body that creates a patient transfer. Who may create it is decided by the action, from what the body points at. */
final class StorePatientTransferRequest extends FormRequest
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
            'stayId' => ['required', 'uuid', Rule::exists('inpatient_stays', 'id')],
            'toWardId' => ['required', 'uuid', Rule::exists('wards', 'id')],
            'toBedId' => ['sometimes', 'nullable', 'uuid', Rule::exists('beds', 'id')],
            'reason' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ];
    }
}
