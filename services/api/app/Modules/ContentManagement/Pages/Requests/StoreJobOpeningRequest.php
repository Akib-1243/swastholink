<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Pages\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a job opening. */
final class StoreJobOpeningRequest extends FormRequest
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
            'slug' => ['required', 'string', 'max:190'],
            'title' => ['required', 'string', 'max:200'],
            'location' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:20000'],
            'closesOn' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
        ];
    }
}
