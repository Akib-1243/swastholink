<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Inventory\Actions;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\Batches\Models\ProductBatch;
use App\Modules\SupplyChain\Inventory\Enums\StockMovementType;
use App\Modules\SupplyChain\Inventory\Models\StockMovement;
use App\Modules\SupplyChain\Inventory\Policies\StockMovementPolicy;
use App\Modules\SupplyChain\Inventory\Requests\StoreStockMovementRequest;
use App\Modules\SupplyChain\Inventory\Services\StockLedger;
use App\Modules\SupplyChain\ProductCatalog\Enums\ProductStatus;
use App\Modules\SupplyChain\Warehouses\Queries\WarehouseQuery;
use App\Shared\Http\Timestamp;
use Illuminate\Validation\ValidationException;

/** Call inside a transaction. */
final class CreateStockMovement
{
    public function __construct(private WarehouseQuery $warehouses, private StockMovementPolicy $policy, private StockLedger $ledger) {}

    public function handle(StoreStockMovementRequest $request, User $user): StockMovement
    {
        $type = StockMovementType::from($request->string('movementType')->toString());
        $warehouse = $this->warehouses->named($user, $request->string('warehouseId')->toString());
        abort_unless($this->policy->record($user, $warehouse->workspace_id, $type), 403,
            $type === StockMovementType::Receipt ? 'Only a verified professional can receive stock.' : 'Only a manager can correct or dispose of stock.');
        $this->ledger->lock($warehouse->id);

        $delta = $request->float('quantityDelta');
        $key = $request->string('idempotencyKey')->toString();
        $values = ['batch_id' => $request->string('batchId')->toString(), 'movement_type' => $type, 'reason_code' => $request->validated('reasonCode')];
        $earlier = StockMovement::query()->where('warehouse_id', $warehouse->id)->where('idempotency_key', $key)->first();
        if ($earlier !== null) {
            abort_unless($earlier->only(array_keys($values)) === $values && (float) $earlier->quantity_delta === $delta, 409, 'This idempotencyKey was used for another movement.');

            return $earlier;
        }

        $at = Timestamp::from($request, 'occurredAt') ?? now();
        $batch = ProductBatch::query()->with('product')->lockForUpdate()->find($values['batch_id']);
        if ($batch === null || ! $batch->product->usableIn($warehouse->workspace_id)) {
            throw ValidationException::withMessages(['batchId' => ['This batch was not found.']]);
        }
        if ($type === StockMovementType::Receipt) {
            abort_unless($batch->usableOn($at) && $batch->product->status === ProductStatus::Active, 409, 'This batch is expired, held back or retired, so it cannot be received.');
        }

        return $this->ledger->move($warehouse->id, $batch->id, $delta, $type, $user, $at, $key, ['reason_code' => $values['reason_code']]);
    }
}
