<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Inventory\Models;

use App\Modules\SupplyChain\Batches\Models\ProductBatch;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One counted batch. The expected amount is what the system said when the count was written down.
 *
 * @property string $id
 * @property string $count_id
 * @property string $batch_id
 * @property string $expected_quantity
 * @property string $counted_quantity
 * @property string|null $movement_id
 * @property-read ProductBatch $batch
 */
final class StockCountItem extends Model
{
    use HasUuids;

    protected $fillable = ['count_id', 'batch_id', 'expected_quantity', 'counted_quantity', 'movement_id'];

    /**
     * @return BelongsTo<ProductBatch, $this>
     */
    public function batch(): BelongsTo
    {
        return $this->belongsTo(ProductBatch::class, 'batch_id');
    }

    public function difference(): float
    {
        return round((float) $this->counted_quantity - (float) $this->expected_quantity, 6);
    }
}
