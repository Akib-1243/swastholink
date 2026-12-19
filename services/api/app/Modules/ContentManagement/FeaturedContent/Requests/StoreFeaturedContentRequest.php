<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\FeaturedContent\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a featured content. */
final class StoreFeaturedContentRequest extends FormRequest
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
            'pageId' => ['sometimes', 'nullable', 'uuid', Rule::exists('content_pages', 'id')],
            'articleId' => ['sometimes', 'nullable', 'uuid', Rule::exists('articles', 'id')],
            'providerProfileId' => ['sometimes', 'nullable', 'uuid', Rule::exists('provider_profiles', 'id')],
            'position' => ['required', 'integer', 'min:0'],
            'sponsored' => ['sometimes', 'boolean'],
            'startsAt' => ['required', ...Timestamp::RULES],
            'endsAt' => ['sometimes', 'nullable', ...Timestamp::RULES],
        ];
    }
}
