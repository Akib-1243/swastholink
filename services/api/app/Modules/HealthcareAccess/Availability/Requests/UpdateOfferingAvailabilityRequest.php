<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Availability\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Foundation\Http\FormRequest;

/** The fields of a offering availability that may be changed. Its workspace never changes. */
final class UpdateOfferingAvailabilityRequest extends FormRequest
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
            'startsAt' => ['sometimes', ...Timestamp::RULES],
            'endsAt' => ['sometimes', ...Timestamp::RULES],
            'capacity' => ['sometimes', 'integer', 'min:1', 'max:1000'],
        ];
    }
}
