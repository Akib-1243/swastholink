<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Availability\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a offering availability. */
final class StoreOfferingAvailabilityRequest extends FormRequest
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
            'serviceOfferingId' => ['required', 'uuid', Rule::exists('service_offerings', 'id')],
            'startsAt' => ['required', ...Timestamp::RULES],
            'endsAt' => ['required', ...Timestamp::RULES, 'after:startsAt'],
            'capacity' => ['required', 'integer', 'min:1', 'max:1000'],
        ];
    }
}
