<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Pages\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** The fields of a job opening that may be changed. Its workspace never changes. */
final class UpdateJobOpeningRequest extends FormRequest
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
            'slug' => ['sometimes', 'string', 'max:190'],
            'title' => ['sometimes', 'string', 'max:200'],
            'location' => ['sometimes', 'string', 'max:150'],
            'body' => ['sometimes', 'string', 'max:20000'],
            'closesOn' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
        ];
    }
}
