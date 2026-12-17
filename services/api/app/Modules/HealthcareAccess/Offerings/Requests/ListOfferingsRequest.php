<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Offerings\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** The list of offerings a patient may choose from. */
final class ListOfferingsRequest extends FormRequest
{
    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'workspaceId' => ['sometimes', 'nullable', 'uuid'],
            'search' => ['sometimes', 'nullable', 'string', 'max:100'],
        ];
    }
}
