<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Inventory\Services;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\Inventory\Enums\StockMovementType;
use App\Modules\SupplyChain\Inventory\Models\StockBalance;
use App\Modules\SupplyChain\Inventory\Models\StockMovement;
use App\Modules\SupplyChain\Warehouses\Enums\WarehouseStatus;
use App\Modules\SupplyChain\Warehouses\Models\Warehouse;
use Illuminate\Support\Carbon;

/** The only writer of stock. Call inside a transaction. */
final class StockLedger
{
    /** Every movement in a warehouse waits for this lock, so two people cannot take the last item. */
    public function lock(string $warehouseId): Warehouse
    {
        return Warehouse::query()->lockForUpdate()->findOrFail($warehouseId);
    }

    public function onHand(string $warehouseId, string $batchId): float
    {
        return (float) StockBalance::query()->where('warehouse_id', $warehouseId)->where('batch_id', $batchId)->value('quantity');
    }

    /**
     * @param  array{reason_code?: string|null, source_type?: string, source_id?: string}  $details
     */
    public function move(string $warehouseId, string $batchId, float $delta, StockMovementType $type, User $user, Carbon $at, string $key, array $details = []): StockMovement
    {
        abort_if($this->lock($warehouseId)->status === WarehouseStatus::Closed, 409, 'This warehouse is closed.');
        abort_if(round($this->onHand($warehouseId, $batchId) + $delta, 6) < 0, 409, 'There is not enough stock.');

        return StockMovement::query()->create([
            ...$details,
            'warehouse_id' => $warehouseId,
            'batch_id' => $batchId,
            'quantity_delta' => $delta,
            'movement_type' => $type,
            'moved_by' => $user->id,
            'occurred_at' => $at,
            'idempotency_key' => $key,
        ]);
    }
}
