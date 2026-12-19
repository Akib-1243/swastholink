<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\FeaturedContent\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The fields of a featured content that may be changed. Its workspace never changes. */
final class UpdateFeaturedContentRequest extends FormRequest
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
            'position' => ['sometimes', 'integer', 'min:0'],
            'sponsored' => ['sometimes', 'boolean'],
            'startsAt' => ['sometimes', ...Timestamp::RULES],
            'endsAt' => ['sometimes', 'nullable', ...Timestamp::RULES],
        ];
    }
}
