<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\ProductCatalog\Models;

use App\Modules\SupplyChain\Batches\Models\ProductBatch;
use App\Modules\SupplyChain\ProductCatalog\Enums\ProductCategory;
use App\Modules\SupplyChain\ProductCatalog\Enums\ProductStatus;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Something that is kept in stock. Without a workspace it belongs to the shared list.
 *
 * @property string $id
 * @property string|null $workspace_id
 * @property string|null $medication_id
 * @property string $code
 * @property string $name
 * @property ProductCategory $category
 * @property string $unit
 * @property bool $requires_batch
 * @property bool $requires_cold_chain
 * @property ProductStatus $status
 * @property int $version
 */
final class Product extends Model
{
    use HasUuids;
    use HasVersion;

    protected $fillable = ['workspace_id', 'medication_id', 'code', 'name', 'category', 'unit', 'requires_batch', 'requires_cold_chain', 'status'];

    protected $attributes = ['requires_batch' => false, 'requires_cold_chain' => false, 'status' => 'active', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['category' => ProductCategory::class, 'requires_batch' => 'boolean', 'requires_cold_chain' => 'boolean', 'status' => ProductStatus::class];
    }

    /**
     * @return HasMany<ProductBatch, $this>
     */
    public function batches(): HasMany
    {
        return $this->hasMany(ProductBatch::class);
    }

    /** A workspace keeps its own products and the shared ones. */
    public function usableIn(string $workspaceId): bool
    {
        return $this->workspace_id === null || $this->workspace_id === $workspaceId;
    }
}
