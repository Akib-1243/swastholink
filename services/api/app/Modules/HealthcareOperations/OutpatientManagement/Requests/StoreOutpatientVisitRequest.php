<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\OutpatientManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The body that creates a outpatient visit. Who may create it is decided by the action, from what the body points at. */
final class StoreOutpatientVisitRequest extends FormRequest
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
            'encounterId' => ['required', 'uuid', Rule::exists('encounters', 'id')],
            'departmentId' => ['required', 'uuid', Rule::exists('departments', 'id')],
            'queueTicketId' => ['sometimes', 'nullable', 'uuid', Rule::exists('queue_tickets', 'id')],
        ];
    }
}
