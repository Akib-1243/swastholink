<?php

declare(strict_types=1);

namespace App\Modules\Analytics\Reporting\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a analytics report run. */
final class StoreAnalyticsReportRunRequest extends FormRequest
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
            'reportKind' => ['required', 'string', 'max:64'],
            'purpose' => ['required', 'string', 'max:255'],
            'parameters' => ['required', 'array'],
            'smallestGroup' => ['required', 'integer', 'max:32767'],
            'documentId' => ['sometimes', 'nullable', 'uuid', Rule::exists('documents', 'id')],
            'finishedAt' => ['sometimes', 'nullable', ...Timestamp::RULES],
            'errorCode' => ['sometimes', 'nullable', 'string', 'max:64'],
        ];
    }
}
