<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\StockTransfers\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One line of a stock transfer, a row of `stock_transfer_items`.
 *
 * @property string $id
 * @property string $transfer_id
 * @property string $batch_id
 * @property string $quantity
 * @property string|null $received_quantity
 */
final class StockTransferItem extends Model
{
    use HasUuids;

    protected $table = 'stock_transfer_items';

    protected $fillable = [
        'transfer_id',
        'batch_id',
        'quantity',
        'received_quantity',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
        ];
    }
}
