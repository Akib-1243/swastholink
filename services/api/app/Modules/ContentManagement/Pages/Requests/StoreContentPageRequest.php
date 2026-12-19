<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Pages\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a content page. */
final class StoreContentPageRequest extends FormRequest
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
            'pageType' => ['required', 'string', 'max:16', Rule::in(['page', 'help', 'faq', 'legal', 'partner'])],
            'slug' => ['required', 'string', 'max:190'],
            'language' => ['required', 'string', 'max:16', Rule::in(['en', 'bn'])],
            'title' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:20000'],
            'position' => ['sometimes', 'nullable', 'integer', 'min:0'],
        ];
    }
}
