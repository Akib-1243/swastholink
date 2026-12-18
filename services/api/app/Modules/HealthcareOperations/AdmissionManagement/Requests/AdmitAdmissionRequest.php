<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\AdmissionManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * The patient is admitted.
 *
 * The stay that holds the admission is named, so the request points at the
 * stay the patient is admitted into.
 */
final class AdmitAdmissionRequest extends FormRequest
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
            'version' => ['required', 'integer', 'min:1'],
            'stayId' => ['required', 'uuid', Rule::exists('inpatient_stays', 'id')],
        ];
    }
}
