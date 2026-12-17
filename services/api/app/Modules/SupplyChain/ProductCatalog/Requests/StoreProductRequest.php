<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\ProductCatalog\Requests;

use App\Modules\SupplyChain\ProductCatalog\Enums\ProductCategory;
use App\Modules\SupplyChain\ProductCatalog\Enums\ProductStatus;
use App\Modules\SupplyChain\ProductCatalog\Policies\ProductPolicy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    private const array COLUMNS = ['workspaceId' => 'workspace_id', 'medicationId' => 'medication_id', 'code' => 'code', 'name' => 'name', 'category' => 'category',
        'unit' => 'unit', 'requiresBatch' => 'requires_batch', 'requiresColdChain' => 'requires_cold_chain', 'status' => 'status'];

    public function authorize(): bool
    {
        return $this->user() !== null && app(ProductPolicy::class)->manage($this->user(), $this->workspaceId());
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $workspaceId = $this->workspaceId();

        return [
            'workspaceId' => ['sometimes', 'nullable', 'uuid'],
            'code' => ['bail', 'required', 'string', 'max:64', 'regex:/^[A-Za-z0-9.\-]+$/D',
                Rule::unique('products', 'code')->where(fn ($q) => $workspaceId === null ? $q->whereNull('workspace_id') : $q->where('workspace_id', $workspaceId))],
            ...$this->details('bail'),
        ];
    }

    /**
     * Only the sent fields, named as the table names them.
     *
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

    /**
     * @return array<string, list<mixed>>
     */
    protected function details(string $need): array
    {
        return [
            'name' => [$need, 'required', 'string', 'max:255'],
            'category' => [$need, 'required', Rule::enum(ProductCategory::class)],
            // What one counted piece is, for example tablet, vial or box.
            'unit' => [$need, 'required', 'string', 'max:32'],
            'medicationId' => ['bail', 'sometimes', 'nullable', 'uuid', Rule::exists('medication_catalog', 'id')->where('status', 'active')],
            'requiresBatch' => ['sometimes', 'boolean'],
            'requiresColdChain' => ['sometimes', 'boolean'],
            'status' => ['sometimes', Rule::enum(ProductStatus::class)],
        ];
    }

    private function workspaceId(): ?string
    {
        $id = $this->input('workspaceId');

        return is_string($id) ? $id : null;
    }
}
