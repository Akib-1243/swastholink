<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ResponseAssignments\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a response assignment. */
final class StoreResponseAssignmentRequest extends FormRequest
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
            'responseId' => ['required', 'uuid', Rule::exists('active_responses', 'id')],
            'responderId' => ['required', 'uuid', Rule::exists('responders', 'id')],
            'vehicleId' => ['sometimes', 'nullable', 'uuid', Rule::exists('fleet_vehicles', 'id')],
            'assignedAt' => ['sometimes', 'nullable', ...Timestamp::RULES],
        ];
    }
}
