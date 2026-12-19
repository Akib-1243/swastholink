<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\WorkforceManagement\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a workforce shift. */
final class StoreWorkforceShiftRequest extends FormRequest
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
            'membershipId' => ['required', 'uuid', Rule::exists('memberships', 'id')],
            'departmentId' => ['sometimes', 'nullable', 'uuid', Rule::exists('departments', 'id')],
            'startsAt' => ['required', ...Timestamp::RULES],
            'endsAt' => ['required', ...Timestamp::RULES],
            'shiftType' => ['required', 'string', 'max:16', Rule::in(['regular', 'on_call', 'overtime'])],
        ];
    }
}
