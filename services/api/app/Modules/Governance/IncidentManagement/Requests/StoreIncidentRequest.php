<?php

declare(strict_types=1);

namespace App\Modules\Governance\IncidentManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** A new incident. */
final class StoreIncidentRequest extends FormRequest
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
            // An incident against no workspace is an incident against the platform.
            'workspaceId' => ['sometimes', 'nullable', 'uuid', Rule::exists('workspaces', 'id')],
            'incidentNumber' => ['required', 'string', 'max:32'],
            'category' => ['required', 'string', Rule::in(['clinical', 'privacy', 'security', 'service', 'response'])],
            'severity' => ['required', 'string', Rule::in(['low', 'medium', 'high', 'critical'])],
            'title' => ['required', 'string', 'max:200'],
            'details' => ['required', 'string', 'max:20000'],
            'occurredAt' => ['required', 'string', 'date'],
            'detectedAt' => ['required', 'string', 'date', 'after_or_equal:occurredAt'],
        ];
    }
}
