<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Warehouses\Actions;

use App\Modules\SupplyChain\Inventory\Models\StockBalance;
use App\Modules\SupplyChain\Inventory\Models\StockCount;
use App\Modules\SupplyChain\Warehouses\Enums\WarehouseStatus;
use App\Modules\SupplyChain\Warehouses\Models\Warehouse;
use App\Modules\SupplyChain\Warehouses\Requests\UpdateWarehouseRequest;

/** Call inside a transaction. */
final class UpdateWarehouse
{
    public function handle(UpdateWarehouseRequest $request, Warehouse $warehouse): void
    {
        $changes = $request->attributesToSave();
        if (isset($changes['facility_id'])) {
            CreateWarehouse::checkFacility($changes['facility_id'], $warehouse->workspace_id);
        }
        // Every stock movement locks the warehouse too, so nothing arrives while it closes.
        Warehouse::query()->lockForUpdate()->findOrFail($warehouse->id);
        if (($changes['status'] ?? null) === WarehouseStatus::Closed->value) {
            abort_if(StockBalance::query()->where('warehouse_id', $warehouse->id)->where('quantity', '>', 0)->exists(), 409, 'This warehouse still has stock.');
            abort_if(StockCount::query()->where('warehouse_id', $warehouse->id)->open()->exists(), 409, 'A stock count of this warehouse is still open.');
        }
        $warehouse->changeAtVersion($request->integer('version'), $changes);
    }
}
