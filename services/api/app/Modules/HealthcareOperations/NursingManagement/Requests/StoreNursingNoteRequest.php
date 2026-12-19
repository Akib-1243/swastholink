<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\NursingManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The body that creates a nursing note. Who may create it is decided by the action, from what the body points at. */
final class StoreNursingNoteRequest extends FormRequest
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
            'stayId' => ['required', 'uuid', Rule::exists('inpatient_stays', 'id')],
            'shift' => ['required', Rule::in(['morning', 'evening', 'night'])],
            'body' => ['required', 'string', 'max:20000'],
        ];
    }
}
