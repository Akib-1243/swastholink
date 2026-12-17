<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Inventory\Queries;

use App\Modules\SupplyChain\Inventory\Models\StockBalance;
use App\Modules\SupplyChain\Inventory\Models\StockMovement;
use Illuminate\Database\Eloquent\Collection;

final class StockMovementQuery
{
    /**
     * The newest movements of one batch in one warehouse.
     *
     * @return Collection<int, StockMovement>
     */
    public function latest(StockBalance $balance, int $limit = 50): Collection
    {
        return StockMovement::query()->with('mover.professional')->where('batch_id', $balance->batch_id)->where('warehouse_id', $balance->warehouse_id)
            ->orderByDesc('occurred_at')->orderByDesc('created_at')->orderBy('id')->limit($limit)->get();
    }
}
