<?php

declare(strict_types=1);

namespace App\Modules\Finance\Compensation\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a compensation entry. */
final class StoreCompensationEntryRequest extends FormRequest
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
            'membershipId' => ['required', 'uuid', Rule::exists('memberships', 'id')],
            'periodStart' => ['required', 'date_format:Y-m-d'],
            'periodEnd' => ['required', 'date_format:Y-m-d'],
            'component' => ['required', 'string', 'max:24', Rule::in(['salary', 'allowance', 'consultation_share', 'bonus', 'deduction'])],
            'amountMinor' => ['required', 'integer', 'min:0'],
            'currency' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/D'],
        ];
    }
}
