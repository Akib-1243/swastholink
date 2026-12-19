<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\PurchaseOrders\Models;

use App\Modules\SupplyChain\PurchaseOrders\Enums\PurchaseOrderStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `purchase_orders`.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string|null $case_id
 * @property string|null $requisition_id
 * @property string $supplier_id
 * @property string $order_number
 * @property string $currency
 * @property int $total_minor
 * @property string $ordered_by
 * @property string|null $approved_by
 * @property \Illuminate\Support\Carbon|null $ordered_at
 * @property \Illuminate\Support\Carbon|null $expected_on
 * @property PurchaseOrderStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class PurchaseOrder extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'purchase_orders';

    protected $fillable = [
        'workspace_id',
        'case_id',
        'requisition_id',
        'supplier_id',
        'order_number',
        'currency',
        'total_minor',
        'ordered_by',
        'approved_by',
        'ordered_at',
        'expected_on',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'draft'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total_minor' => 'integer',
            'ordered_at' => 'datetime',
            'expected_on' => 'date',
            'version' => 'integer',
            'status' => PurchaseOrderStatus::class,
        ];
    }
}
