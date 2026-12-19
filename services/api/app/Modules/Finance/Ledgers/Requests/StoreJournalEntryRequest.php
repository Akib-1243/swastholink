<?php

declare(strict_types=1);

namespace App\Modules\Finance\Ledgers\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a journal entry. */
final class StoreJournalEntryRequest extends FormRequest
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
            'workspaceId' => ['required', 'uuid', Rule::exists('workspaces', 'id')],
            'currency' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/D'],
            'description' => ['required', 'string', 'max:255'],
            'sourceType' => ['sometimes', 'nullable', 'string', 'max:64'],
            'sourceId' => ['sometimes', 'nullable', 'uuid'],
            'entryDate' => ['required', 'date_format:Y-m-d'],
            'reversesId' => ['sometimes', 'nullable', 'uuid', Rule::exists('journal_entries', 'id')],
        ];
    }
}
