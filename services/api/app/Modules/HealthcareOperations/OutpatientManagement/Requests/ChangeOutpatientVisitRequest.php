<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\OutpatientManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The patient is seen, or the visit does not go ahead. */
final class ChangeOutpatientVisitRequest extends FormRequest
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
            'disposition' => ['sometimes', 'string', Rule::in(['home', 'admitted', 'referred', 'left', 'unknown'])],
        ];
    }
}
