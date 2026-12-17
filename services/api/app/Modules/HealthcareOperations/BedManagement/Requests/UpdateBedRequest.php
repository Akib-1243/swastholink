<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\BedManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The correction of a bed while it is still available. */
final class UpdateBedRequest extends FormRequest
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
            'code' => ['sometimes', 'string', 'max:32'],
            'status' => ['sometimes', Rule::in(['available', 'cleaning', 'maintenance', 'closed'])],
        ];
    }
}
