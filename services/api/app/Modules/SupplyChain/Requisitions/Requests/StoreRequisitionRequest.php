<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Requisitions\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a requisition. */
final class StoreRequisitionRequest extends FormRequest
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
            'caseId' => ['sometimes', 'nullable', 'uuid', Rule::exists('procurement_cases', 'id')],
            'workspaceId' => ['required', 'uuid', Rule::exists('workspaces', 'id')],
            'warehouseId' => ['required', 'uuid', Rule::exists('warehouses', 'id')],
            'neededOn' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
        ];
    }
}
