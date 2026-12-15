<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\ConnectionManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class StoreConnectionRequest extends FormRequest
{
    /** The controller looks only among the systems the user manages. */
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
            'externalSystemId' => ['required', 'uuid'],
            // Sending data out is not part of the MVP.
            'allowedDirection' => ['required', 'in:inbound'],
        ];
    }
}
