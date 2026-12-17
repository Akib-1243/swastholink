<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\InpatientManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The patient leaves the hospital, or the stay will not happen. */
final class DischargeInpatientStayRequest extends FormRequest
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
            'dischargeType' => ['sometimes', 'string', Rule::in(['home', 'hospital', 'transfer', 'self', 'cancelled'])],
        ];
    }
}
