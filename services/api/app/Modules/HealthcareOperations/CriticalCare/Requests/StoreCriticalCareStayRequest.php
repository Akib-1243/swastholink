<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\CriticalCare\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The body that creates a critical care stay. Who may create it is decided by the action, from what the body points at. */
final class StoreCriticalCareStayRequest extends FormRequest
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
            'wardId' => ['required', 'uuid', Rule::exists('wards', 'id')],
            'startedAt' => ['sometimes', 'nullable', ...Timestamp::RULES],
            'ventilated' => ['sometimes', 'boolean'],
        ];
    }
}
