<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\StockTransfers\Models;

use App\Modules\SupplyChain\StockTransfers\Enums\StockTransferStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * One row of `stock_transfers`.
 *
 * @property string $id
 * @property string $from_warehouse_id
 * @property string $to_warehouse_id
 * @property string $transfer_number
 * @property string $requested_by
 * @property \Illuminate\Support\Carbon|null $sent_at
 * @property \Illuminate\Support\Carbon|null $received_at
 * @property string|null $received_by
 * @property StockTransferStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class StockTransfer extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'stock_transfers';

    protected $fillable = [
        'from_warehouse_id',
        'to_warehouse_id',
        'transfer_number',
        'requested_by',
        'sent_at',
        'received_at',
        'received_by',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'draft'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
            'received_at' => 'datetime',
            'version' => 'integer',
            'status' => StockTransferStatus::class,
        ];
    }

    /**
     * @return HasMany<StockTransferItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(StockTransferItem::class, 'transfer_id');
    }
}
