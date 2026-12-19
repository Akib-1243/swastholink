<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\QueueManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The body that creates a queue ticket. Who may create it is decided by the action, from what the body points at. */
final class StoreQueueTicketRequest extends FormRequest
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
            'workspaceId' => ['required', 'uuid', Rule::exists('workspaces', 'id')],
            'departmentId' => ['required', 'uuid', Rule::exists('departments', 'id')],
            'patientId' => ['required', 'uuid', Rule::exists('patients', 'id')],
            'appointmentId' => ['sometimes', 'nullable', 'uuid', Rule::exists('appointments', 'id')],
            'checkInPointId' => ['sometimes', 'nullable', 'uuid', Rule::exists('check_in_points', 'id')],
            'priority' => ['sometimes', Rule::in(['normal', 'elderly', 'emergency'])],
        ];
    }
}
