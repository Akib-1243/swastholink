<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Warehouses\Requests;

use App\Modules\SupplyChain\Warehouses\Enums\WarehouseStatus;
use App\Modules\SupplyChain\Warehouses\Enums\WarehouseType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The code is on the shelves and in old papers, so it never changes. */
final class UpdateWarehouseRequest extends FormRequest
{
    private const array COLUMNS = ['name' => 'name', 'warehouseType' => 'warehouse_type', 'facilityId' => 'facility_id', 'status' => 'status'];

    /** The controller decides, because the warehouse knows its workspace. */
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
            'workspaceId' => ['missing'],
            'code' => ['missing'],
            'name' => ['sometimes', 'required', 'string', 'max:150'],
            'warehouseType' => ['sometimes', 'required', Rule::enum(WarehouseType::class)],
            'facilityId' => ['sometimes', 'nullable', 'uuid'],
            'status' => ['sometimes', 'required', Rule::enum(WarehouseStatus::class)],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function attributesToSave(): array
    {
        $attributes = [];
        foreach (self::COLUMNS as $field => $column) {
            if ($this->has($field)) {
                $attributes[$column] = $this->validated($field);
            }
        }

        return $attributes;
    }
}
