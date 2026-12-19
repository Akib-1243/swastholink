<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Receiving\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One line of a receipt, a row of `receipt_items`.
 *
 * @property string $id
 * @property string $receipt_id
 * @property string $purchase_order_item_id
 * @property string $batch_id
 * @property string $quantity
 * @property string $rejected_quantity
 * @property string|null $movement_id
 */
final class ReceiptItem extends Model
{
    use HasUuids;

    protected $table = 'receipt_items';

    protected $fillable = [
        'receipt_id',
        'purchase_order_item_id',
        'batch_id',
        'quantity',
        'rejected_quantity',
        'movement_id',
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
