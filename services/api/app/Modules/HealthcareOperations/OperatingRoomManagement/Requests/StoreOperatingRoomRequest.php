<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\OperatingRoomManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** A new operating room. */
final class StoreOperatingRoomRequest extends FormRequest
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
            'facilityId' => ['required', 'uuid', Rule::exists('healthcare_facilities', 'id')],
            'code' => ['required', 'string', 'max:32'],
            'name' => ['required', 'string', 'max:255'],
        ];
    }
}
