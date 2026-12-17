<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\BloodServices\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** A new unit of blood. */
final class StoreBloodUnitRequest extends FormRequest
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
            'unitCode' => ['required', 'string', 'max:32'],
            'component' => ['required', 'string', 'max:32'],
            'bloodGroup' => ['required', 'string', 'max:8'],
            'rh' => ['required', 'string', 'max:8'],
            'collectedAt' => ['required', 'date'],
            'expiresAt' => ['required', 'date', 'after:collectedAt'],
        ];
    }
}
