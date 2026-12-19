<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Announcements\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The fields of a announcement that may be changed. Its workspace never changes. */
final class UpdateAnnouncementRequest extends FormRequest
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
            'audience' => ['sometimes', 'string', 'max:16', Rule::in(['everyone', 'patients', 'professionals', 'workspace'])],
            'title' => ['sometimes', 'string', 'max:200'],
            'body' => ['sometimes', 'string', 'max:20000'],
            'startsAt' => ['sometimes', ...Timestamp::RULES],
            'endsAt' => ['sometimes', 'nullable', ...Timestamp::RULES],
        ];
    }
}
