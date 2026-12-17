<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Reservations\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** A caller says which version of the reservation they read. */
final class ChangeReservationStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'version' => ['required', 'integer', 'min:1'],
        ];
    }
}
