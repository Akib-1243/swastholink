<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Inventory\Actions;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\Batches\Models\ProductBatch;
use App\Modules\SupplyChain\Inventory\Models\StockCount;
use App\Modules\SupplyChain\Inventory\Policies\StockMovementPolicy;
use App\Modules\SupplyChain\Inventory\Requests\StoreStockCountRequest;
use App\Modules\SupplyChain\Inventory\Services\StockLedger;
use App\Modules\SupplyChain\Warehouses\Enums\WarehouseStatus;
use App\Modules\SupplyChain\Warehouses\Queries\WarehouseQuery;
use Illuminate\Validation\ValidationException;

/** Call inside a transaction. */
final class CreateStockCount
{
    public function __construct(private WarehouseQuery $warehouses, private StockMovementPolicy $policy, private StockLedger $ledger) {}

    public function handle(StoreStockCountRequest $request, User $user): StockCount
    {
        $warehouse = $this->warehouses->named($user, $request->string('warehouseId')->toString());
        abort_unless($this->policy->count($user, $warehouse->workspace_id), 403, 'Only a verified professional can count stock.');
        $warehouse = $this->ledger->lock($warehouse->id);
        abort_if($warehouse->status === WarehouseStatus::Closed, 409, 'This warehouse is closed.');
        // Two open counts would correct the same difference twice.
        abort_if(StockCount::query()->where('warehouse_id', $warehouse->id)->open()->exists(), 409, 'Another count of this warehouse is still open.');

        /** @var list<array{batchId: string, countedQuantity: int|float|string}> $items */
        $items = $request->validated('items');
        $batches = ProductBatch::query()->with('product')->findMany(array_column($items, 'batchId'))->keyBy('id');
        $count = StockCount::query()->create(['warehouse_id' => $warehouse->id, 'counted_on' => $request->validated('countedOn'), 'counted_by' => $user->id]);
        foreach ($items as $index => $item) {
            $batch = $batches->get(strtolower($item['batchId']));
            if ($batch === null || ! $batch->product->usableIn($warehouse->workspace_id)) {
                throw ValidationException::withMessages(["items.{$index}.batchId" => ['This batch was not found.']]);
            }
            $count->items()->create(['batch_id' => $batch->id, 'counted_quantity' => $item['countedQuantity'], 'expected_quantity' => $this->ledger->onHand($warehouse->id, $batch->id)]);
        }

        return $count;
    }
}
