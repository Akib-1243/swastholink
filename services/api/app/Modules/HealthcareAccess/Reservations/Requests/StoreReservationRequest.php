<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Reservations\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Holds places in an open availability window while the booking is made. */
final class StoreReservationRequest extends FormRequest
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
            'availabilityId' => ['required', 'uuid', Rule::exists('offering_availability', 'id')],
            'quantity' => ['sometimes', 'integer', 'min:1', 'max:5'],
        ];
    }
}
