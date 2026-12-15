<?php

declare(strict_types=1);

namespace App\Modules\Platform\Organizations\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** The fields every kind of organization has. Enrollment adds the healthcare ones. */
class StoreOrganizationRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:120', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
        ];
    }
}
