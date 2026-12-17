<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Batches\Queries;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\Batches\Models\ProductBatch;
use App\Modules\SupplyChain\ProductCatalog\Queries\ProductQuery;
use App\Shared\Support\SearchTerm;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** Whoever sees the product sees its batches. */
final class ProductBatchQuery
{
    public function __construct(private ProductQuery $products) {}

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, ProductBatch>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        $query = $this->visibleTo($user)
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->whereHas('product', fn ($p) => $p->where(fn ($own) => $own->whereNull('workspace_id')->orWhere('workspace_id', $id))))
            ->when($filters['productId'] ?? null, fn ($q, $id) => $q->where('product_id', $id))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['expiresBefore'] ?? null, fn ($q, $day) => $q->where('expires_on', '<', $day));
        SearchTerm::apply($query, ['lot_number'], $filters['search'] ?? null);

        return $query->orderBy('expires_on')->orderBy('lot_number')->orderBy('id')->paginate($perPage);
    }

    /**
     * @return Builder<ProductBatch>
     */
    public function visibleTo(User $user): Builder
    {
        return ProductBatch::query()->with('product')->whereIn('product_id', $this->products->visibleTo($user)->select('id'));
    }
}
