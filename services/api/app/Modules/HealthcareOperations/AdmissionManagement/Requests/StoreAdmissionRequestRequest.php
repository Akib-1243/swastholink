<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\AdmissionManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The body that creates a admission request. Who may create it is decided by the action, from what the body points at. */
final class StoreAdmissionRequestRequest extends FormRequest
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
            'patientId' => ['required', 'uuid', Rule::exists('patients', 'id')],
            'workspaceId' => ['required', 'uuid', Rule::exists('workspaces', 'id')],
            'wardType' => ['required', Rule::in(['general', 'cabin', 'icu', 'hdu', 'nicu', 'maternity', 'emergency', 'isolation'])],
            'priority' => ['sometimes', Rule::in(['planned', 'urgent', 'emergency'])],
            'reason' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'wantedOn' => ['sometimes', 'nullable', 'date_format:Y-m-d', 'after_or_equal:today'],
        ];
    }
}
