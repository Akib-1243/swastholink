<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Inventory\Models;

use App\Modules\SupplyChain\Batches\Models\ProductBatch;
use App\Modules\SupplyChain\Warehouses\Models\Warehouse;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * How much of a batch is in a warehouse now. The database keeps it from the movements; the application only reads it.
 *
 * @property string $id
 * @property string $warehouse_id
 * @property string $batch_id
 * @property string $quantity
 * @property Carbon|null $updated_at
 * @property-read Warehouse $warehouse
 * @property-read ProductBatch $batch
 */
final class StockBalance extends Model
{
    use HasUuids;

    /**
     * @return BelongsTo<Warehouse, $this>
     */
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    /**
     * @return BelongsTo<ProductBatch, $this>
     */
    public function batch(): BelongsTo
    {
        return $this->belongsTo(ProductBatch::class, 'batch_id');
    }
}
