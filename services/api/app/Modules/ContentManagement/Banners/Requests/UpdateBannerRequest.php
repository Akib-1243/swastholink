<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Banners\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The fields of a banner that may be changed. Its workspace never changes. */
final class UpdateBannerRequest extends FormRequest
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
            'title' => ['sometimes', 'string', 'max:200'],
            'mediaId' => ['sometimes', 'nullable', 'uuid', Rule::exists('media_assets', 'id')],
            'destinationPath' => ['sometimes', 'nullable', 'string', 'max:300'],
            'startsAt' => ['sometimes', ...Timestamp::RULES],
            'endsAt' => ['sometimes', 'nullable', ...Timestamp::RULES],
            'position' => ['sometimes', 'integer', 'min:0'],
        ];
    }
}
