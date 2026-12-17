<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\BedManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** A patient takes a bed. */
final class AssignBedRequest extends FormRequest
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
            'version' => ['required', 'integer', 'min:1'],
            'stayId' => ['required', 'uuid', Rule::exists('inpatient_stays', 'id')],
        ];
    }
}
