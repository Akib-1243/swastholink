<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\Dispatch\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** A dispatcher sends a responder, and maybe a vehicle, to an open response. */
final class AssignResponseRequest extends FormRequest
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
            'note' => ['sometimes', 'nullable', 'string', 'max:500'],
        ];
    }
}
