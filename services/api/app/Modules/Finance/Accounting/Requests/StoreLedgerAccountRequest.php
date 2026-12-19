<?php

declare(strict_types=1);

namespace App\Modules\Finance\Accounting\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a ledger account. */
final class StoreLedgerAccountRequest extends FormRequest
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
            'code' => ['required', 'string', 'max:32'],
            'name' => ['required', 'string', 'max:150'],
            'accountType' => ['required', 'string', 'max:16', Rule::in(['asset', 'liability', 'equity', 'income', 'expense'])],
            'currency' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/D'],
            'parentId' => ['sometimes', 'nullable', 'uuid', Rule::exists('ledger_accounts', 'id')],
        ];
    }
}
