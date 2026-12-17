<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Inventory\Queries;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\Inventory\Models\StockCount;
use App\Modules\SupplyChain\Warehouses\Queries\WarehouseQuery;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

final class StockCountQuery
{
    public function __construct(private WarehouseQuery $warehouses) {}

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, StockCount>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->whereHas('warehouse', fn ($w) => $w->where('workspace_id', $id)))
            ->when($filters['warehouseId'] ?? null, fn ($q, $id) => $q->where('warehouse_id', $id))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('counted_on')->orderByDesc('created_at')->orderBy('id')->paginate($perPage);
    }

    /**
     * @return Builder<StockCount>
     */
    public function visibleTo(User $user): Builder
    {
        return StockCount::query()->with(['warehouse', 'items.batch.product', 'counter.professional', 'approver.professional'])
            ->whereIn('warehouse_id', $this->warehouses->visibleTo($user)->select('id'));
    }
}
