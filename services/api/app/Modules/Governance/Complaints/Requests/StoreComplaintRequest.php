<?php

declare(strict_types=1);

namespace App\Modules\Governance\Complaints\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** A new complaint. */
final class StoreComplaintRequest extends FormRequest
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
            // A complaint against no workspace is a complaint against the platform.
            'workspaceId' => ['sometimes', 'nullable', 'uuid', Rule::exists('workspaces', 'id')],
            'patientId' => ['sometimes', 'nullable', 'uuid', Rule::exists('patients', 'id')],
            'complaintNumber' => ['required', 'string', 'max:32'],
            'category' => ['required', 'string', 'max:64'],
            'body' => ['required', 'string', 'max:20000'],
        ];
    }
}
