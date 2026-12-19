<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Inventory\Models;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\Inventory\Enums\StockCountStatus;
use App\Modules\SupplyChain\Warehouses\Models\Warehouse;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * Somebody counted what is really on the shelves.
 *
 * @property string $id
 * @property string $warehouse_id
 * @property Carbon $counted_on
 * @property string $counted_by
 * @property string|null $approved_by
 * @property StockCountStatus $status
 * @property int $version
 * @property-read Warehouse $warehouse
 * @property-read Collection<int, StockCountItem> $items
 * @property-read User|null $counter
 * @property-read User|null $approver
 *
 * @method static Builder<StockCount> open()
 */
final class StockCount extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = ['warehouse_id', 'counted_on', 'counted_by', 'approved_by', 'status'];

    protected $attributes = ['status' => 'draft', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['counted_on' => 'date', 'status' => StockCountStatus::class];
    }

    /**
     * @param  Builder<StockCount>  $query
     */
    public function scopeOpen(Builder $query): void
    {
        $query->whereIn('status', StockCountStatus::OPEN);
    }

    /**
     * @return BelongsTo<Warehouse, $this>
     */
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    /**
     * @return HasMany<StockCountItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(StockCountItem::class, 'count_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function counter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'counted_by');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
