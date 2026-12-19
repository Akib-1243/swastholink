<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\BedManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The body that creates a bed. Who may create it is decided by the action, from what the body points at. */
final class StoreBedRequest extends FormRequest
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
            'wardId' => ['required', 'uuid', Rule::exists('wards', 'id')],
            'code' => ['required', 'string', 'max:32'],
            'bedType' => ['sometimes', Rule::in(['general', 'cabin', 'icu', 'hdu', 'ccu', 'nicu', 'picu', 'isolation'])],
            'label' => ['sometimes', 'nullable', 'string', 'max:64'],
        ];
    }
}
