<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\SEO\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The fields of a seo metadata that may be changed. Its workspace never changes. */
final class UpdateSeoMetadataRequest extends FormRequest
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
            'pageId' => ['sometimes', 'nullable', 'uuid', Rule::exists('content_pages', 'id')],
            'articleId' => ['sometimes', 'nullable', 'uuid', Rule::exists('articles', 'id')],
            'routePath' => ['sometimes', 'nullable', 'string', 'max:300'],
            'title' => ['sometimes', 'string', 'max:200'],
            'description' => ['sometimes', 'nullable', 'string', 'max:320'],
            'canonicalPath' => ['sometimes', 'nullable', 'string', 'max:300'],
            'noindex' => ['sometimes', 'boolean'],
        ];
    }
}
