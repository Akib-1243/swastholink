<?php

declare(strict_types=1);

namespace App\Modules\Finance\Settlements\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a settlement. */
final class StoreSettlementRequest extends FormRequest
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
            'gateway' => ['required', 'string', 'max:32'],
            'gatewayRef' => ['required', 'string', 'max:190'],
            'grossMinor' => ['required', 'integer', 'min:0'],
            'feeMinor' => ['required', 'integer', 'min:0'],
            'netMinor' => ['required', 'integer', 'min:0'],
            'currency' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/D'],
            'periodStart' => ['required', 'date_format:Y-m-d'],
            'periodEnd' => ['required', 'date_format:Y-m-d'],
        ];
    }
}
