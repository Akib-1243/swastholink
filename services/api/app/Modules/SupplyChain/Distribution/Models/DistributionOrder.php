<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Distribution\Models;

use App\Modules\SupplyChain\Distribution\Enums\DistributionOrderStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * One row of `distribution_orders`.
 *
 * @property string $id
 * @property string $warehouse_id
 * @property string $recipient_id
 * @property string $order_number
 * @property string $requested_by
 * @property \Illuminate\Support\Carbon|null $dispatched_at
 * @property \Illuminate\Support\Carbon|null $delivered_at
 * @property DistributionOrderStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class DistributionOrder extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'distribution_orders';

    protected $fillable = [
        'warehouse_id',
        'recipient_id',
        'order_number',
        'requested_by',
        'dispatched_at',
        'delivered_at',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'draft'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'dispatched_at' => 'datetime',
            'delivered_at' => 'datetime',
            'version' => 'integer',
            'status' => DistributionOrderStatus::class,
        ];
    }

    /**
     * @return HasMany<DistributionItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(DistributionItem::class, 'distribution_id');
    }
}
