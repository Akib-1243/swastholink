<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Warehouses\Requests;

use App\Modules\SupplyChain\Warehouses\Enums\WarehouseType;
use App\Modules\SupplyChain\Warehouses\Policies\WarehousePolicy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreWarehouseRequest extends FormRequest
{
    public function authorize(): bool
    {
        $workspaceId = $this->input('workspaceId');

        return $this->user() !== null && is_string($workspaceId) && app(WarehousePolicy::class)->manage($this->user(), $workspaceId);
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'workspaceId' => ['bail', 'required', 'uuid'],
            'code' => ['bail', 'required', 'string', 'max:32', 'regex:/^[A-Za-z0-9.\-]+$/D',
                Rule::unique('warehouses', 'code')->where('workspace_id', $this->string('workspaceId')->toString())],
            'name' => ['required', 'string', 'max:150'],
            'warehouseType' => ['required', Rule::enum(WarehouseType::class)],
            'facilityId' => ['sometimes', 'nullable', 'uuid'],
        ];
    }
}
