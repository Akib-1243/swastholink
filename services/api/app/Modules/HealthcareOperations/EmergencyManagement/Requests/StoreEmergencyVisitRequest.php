<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\EmergencyManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The body that creates a emergency visit. Who may create it is decided by the action, from what the body points at. */
final class StoreEmergencyVisitRequest extends FormRequest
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
            'arrivalMode' => ['required', Rule::in(['walk_in', 'ambulance', 'referred', 'police'])],
        ];
    }
}
