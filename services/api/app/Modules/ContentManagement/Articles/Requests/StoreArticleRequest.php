<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Articles\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a article. */
final class StoreArticleRequest extends FormRequest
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
            'category' => ['required', 'string', 'max:16', Rule::in(['news', 'health'])],
            'slug' => ['required', 'string', 'max:190'],
            'language' => ['required', 'string', 'max:16', Rule::in(['en', 'bn'])],
            'title' => ['required', 'string', 'max:200'],
            'summary' => ['sometimes', 'nullable', 'string', 'max:20000'],
            'body' => ['required', 'string', 'max:20000'],
            'medicalReviewerId' => ['sometimes', 'nullable', 'uuid', Rule::exists('professionals', 'id')],
            'reviewedOn' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
            'specialtyId' => ['sometimes', 'nullable', 'uuid', Rule::exists('specialties', 'id')],
            'coverMediaId' => ['sometimes', 'nullable', 'uuid', Rule::exists('media_assets', 'id')],
        ];
    }
}
