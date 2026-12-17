<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Inventory\Actions;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\Inventory\Enums\StockCountStatus;
use App\Modules\SupplyChain\Inventory\Enums\StockMovementType;
use App\Modules\SupplyChain\Inventory\Models\StockCount;
use App\Modules\SupplyChain\Inventory\Services\StockLedger;

/** Writes one adjustment for each difference. Call inside a transaction, after the access check. */
final class ApproveStockCount
{
    public function __construct(private StockLedger $ledger) {}

    public function handle(StockCount $count, int $version, User $user): void
    {
        $this->ledger->lock($count->warehouse_id);
        $count->step($version, StockCountStatus::Approved, function () use ($count, $user): array {
            foreach ($count->items as $item) {
                if ($item->difference() !== 0.0) {
                    $movement = $this->ledger->move($count->warehouse_id, $item->batch_id, $item->difference(), StockMovementType::Adjustment, $user, now(), "count:{$item->id}",
                        ['reason_code' => 'stock_count', 'source_type' => 'stock_count', 'source_id' => $count->id]);
                    $item->update(['movement_id' => $movement->id]);
                }
            }

            return ['approved_by' => $user->id];
        });
    }
}
