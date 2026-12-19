<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Returns\Models;

use App\Modules\SupplyChain\Returns\Enums\StockReturnStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `stock_returns`.
 *
 * @property string $id
 * @property string $warehouse_id
 * @property string $batch_id
 * @property string|null $supplier_id
 * @property string|null $dispense_id
 * @property string $quantity
 * @property string $reason_code
 * @property string $recorded_by
 * @property string|null $movement_id
 * @property StockReturnStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class StockReturn extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'stock_returns';

    protected $fillable = [
        'warehouse_id',
        'batch_id',
        'supplier_id',
        'dispense_id',
        'quantity',
        'reason_code',
        'recorded_by',
        'movement_id',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'requested'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'version' => 'integer',
            'status' => StockReturnStatus::class,
        ];
    }
}
