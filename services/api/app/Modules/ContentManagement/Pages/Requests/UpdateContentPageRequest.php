<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Pages\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The fields of a content page that may be changed. Its workspace never changes. */
final class UpdateContentPageRequest extends FormRequest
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
            'pageType' => ['sometimes', 'string', 'max:16', Rule::in(['page', 'help', 'faq', 'legal', 'partner'])],
            'slug' => ['sometimes', 'string', 'max:190'],
            'language' => ['sometimes', 'string', 'max:16', Rule::in(['en', 'bn'])],
            'title' => ['sometimes', 'string', 'max:200'],
            'body' => ['sometimes', 'string', 'max:20000'],
            'position' => ['sometimes', 'nullable', 'integer', 'min:0'],
        ];
    }
}
