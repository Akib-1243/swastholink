<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Inventory\Queries;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\Inventory\Models\StockBalance;
use App\Modules\SupplyChain\Warehouses\Queries\WarehouseQuery;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** Every member of the workspace reads its stock. */
final class StockBalanceQuery
{
    public function __construct(private WarehouseQuery $warehouses) {}

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, StockBalance>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->join('product_batches', 'product_batches.id', '=', 'stock_balances.batch_id')
            ->join('products', 'products.id', '=', 'product_batches.product_id')
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->whereHas('warehouse', fn ($w) => $w->where('workspace_id', $id)))
            ->when($filters['warehouseId'] ?? null, fn ($q, $id) => $q->where('stock_balances.warehouse_id', $id))
            ->when($filters['productId'] ?? null, fn ($q, $id) => $q->where('product_batches.product_id', $id))
            ->when($filters['expiresBefore'] ?? null, fn ($q, $day) => $q->where('product_batches.expires_on', '<', $day))
            ->orderBy('products.name')->orderBy('product_batches.expires_on')->orderBy('stock_balances.id')->paginate($perPage);
    }

    /**
     * @return Builder<StockBalance>
     */
    public function visibleTo(User $user): Builder
    {
        return StockBalance::query()->select('stock_balances.*')->with(['warehouse', 'batch.product'])
            ->whereIn('stock_balances.warehouse_id', $this->warehouses->visibleTo($user)->select('id'));
    }
}
