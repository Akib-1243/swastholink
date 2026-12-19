<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Receiving\Models;

use App\Modules\SupplyChain\Receiving\Enums\ReceiptStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * One row of `receipts`.
 *
 * @property string $id
 * @property string $purchase_order_id
 * @property string $warehouse_id
 * @property string $receipt_number
 * @property string|null $supplier_invoice_ref
 * @property string $received_by
 * @property \Illuminate\Support\Carbon $received_at
 * @property ReceiptStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class Receipt extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'receipts';

    protected $fillable = [
        'purchase_order_id',
        'warehouse_id',
        'receipt_number',
        'supplier_invoice_ref',
        'received_by',
        'received_at',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'draft'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'received_at' => 'datetime',
            'version' => 'integer',
            'status' => ReceiptStatus::class,
        ];
    }

    /**
     * @return HasMany<ReceiptItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(ReceiptItem::class, 'receipt_id');
    }
}
