<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Banners\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a banner. */
final class StoreBannerRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:200'],
            'mediaId' => ['sometimes', 'nullable', 'uuid', Rule::exists('media_assets', 'id')],
            'destinationPath' => ['sometimes', 'nullable', 'string', 'max:300'],
            'startsAt' => ['required', ...Timestamp::RULES],
            'endsAt' => ['sometimes', 'nullable', ...Timestamp::RULES],
            'position' => ['required', 'integer', 'min:0'],
        ];
    }
}
