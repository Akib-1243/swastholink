<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\Readiness\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a readiness check. */
final class StoreReadinessCheckRequest extends FormRequest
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
            'vehicleId' => ['sometimes', 'nullable', 'uuid', Rule::exists('fleet_vehicles', 'id')],
            'checklist' => ['required', 'array'],
            'outcome' => ['required', 'string', 'max:16', Rule::in(['ready', 'limited', 'not_ready'])],
            'checkedAt' => ['sometimes', 'nullable', ...Timestamp::RULES],
        ];
    }
}
