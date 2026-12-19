<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Announcements\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a announcement. */
final class StoreAnnouncementRequest extends FormRequest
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
            'workspaceId' => ['sometimes', 'nullable', 'uuid', Rule::exists('workspaces', 'id')],
            'audience' => ['required', 'string', 'max:16', Rule::in(['everyone', 'patients', 'professionals', 'workspace'])],
            'title' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:20000'],
            'startsAt' => ['required', ...Timestamp::RULES],
            'endsAt' => ['sometimes', 'nullable', ...Timestamp::RULES],
        ];
    }
}
