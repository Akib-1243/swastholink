<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Batches\Models;

use App\Modules\SupplyChain\Batches\Enums\BatchStatus;
use App\Modules\SupplyChain\ProductCatalog\Models\Product;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * One lot of a product.
 *
 * @property string $id
 * @property string $product_id
 * @property string $lot_number
 * @property string|null $manufacturer
 * @property Carbon|null $manufactured_on
 * @property Carbon|null $expires_on
 * @property BatchStatus $status
 * @property int $version
 * @property-read Product $product
 */
final class ProductBatch extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = ['product_id', 'lot_number', 'manufacturer', 'manufactured_on', 'expires_on', 'status'];

    protected $attributes = ['status' => 'available', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['manufactured_on' => 'date', 'expires_on' => 'date', 'status' => BatchStatus::class];
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /** The batch may still be used on its last day. Days follow Dhaka. */
    public function expiredOn(Carbon $moment): bool
    {
        return $this->expires_on !== null && $this->expires_on->toDateString() < $moment->copy()->setTimezone('Asia/Dhaka')->toDateString();
    }

    public function usableOn(Carbon $moment): bool
    {
        return $this->status === BatchStatus::Available && ! $this->expiredOn($moment);
    }
}
