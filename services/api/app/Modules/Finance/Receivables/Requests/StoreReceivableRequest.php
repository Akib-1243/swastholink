<?php

declare(strict_types=1);

namespace App\Modules\Finance\Receivables\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Puts an issued invoice on the books as money owed by a date. */
final class StoreReceivableRequest extends FormRequest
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
            'invoiceId' => ['required', 'uuid', Rule::exists('invoices', 'id')],
            'dueAt' => ['required', ...Timestamp::RULES],
            'version' => ['required', 'integer', 'min:1'],
        ];
    }
}
