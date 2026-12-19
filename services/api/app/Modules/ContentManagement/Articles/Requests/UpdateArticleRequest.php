<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Articles\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The fields of a article that may be changed. Its workspace never changes. */
final class UpdateArticleRequest extends FormRequest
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
            'category' => ['sometimes', 'string', 'max:16', Rule::in(['news', 'health'])],
            'slug' => ['sometimes', 'string', 'max:190'],
            'language' => ['sometimes', 'string', 'max:16', Rule::in(['en', 'bn'])],
            'title' => ['sometimes', 'string', 'max:200'],
            'summary' => ['sometimes', 'nullable', 'string', 'max:20000'],
            'body' => ['sometimes', 'string', 'max:20000'],
            'medicalReviewerId' => ['sometimes', 'nullable', 'uuid', Rule::exists('professionals', 'id')],
            'reviewedOn' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
            'specialtyId' => ['sometimes', 'nullable', 'uuid', Rule::exists('specialties', 'id')],
            'coverMediaId' => ['sometimes', 'nullable', 'uuid', Rule::exists('media_assets', 'id')],
        ];
    }
}
