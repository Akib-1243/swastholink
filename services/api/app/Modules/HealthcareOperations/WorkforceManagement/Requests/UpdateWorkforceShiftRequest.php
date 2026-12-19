<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\WorkforceManagement\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The fields of a workforce shift that may be changed. Its workspace never changes. */
final class UpdateWorkforceShiftRequest extends FormRequest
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
            'departmentId' => ['sometimes', 'nullable', 'uuid', Rule::exists('departments', 'id')],
            'startsAt' => ['sometimes', ...Timestamp::RULES],
            'endsAt' => ['sometimes', ...Timestamp::RULES],
            'shiftType' => ['sometimes', 'string', 'max:16', Rule::in(['regular', 'on_call', 'overtime'])],
        ];
    }
}
