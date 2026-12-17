<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\WardManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The correction of a ward. */
final class UpdateWardRequest extends FormRequest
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
            'name' => ['sometimes', 'string', 'max:255'],
            'wardType' => ['sometimes', 'string', 'max:64'],
            'genderRule' => ['sometimes', Rule::in(['any', 'male', 'female'])],
            'status' => ['sometimes', Rule::in(['active', 'closed'])],
        ];
    }
}
