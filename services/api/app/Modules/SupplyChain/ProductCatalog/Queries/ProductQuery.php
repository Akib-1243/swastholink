<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\ProductCatalog\Queries;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\ProductCatalog\Models\Product;
use App\Shared\Support\SearchTerm;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** The shared list, and the products of the workspaces the user belongs to. Retired products stay readable, because stock may remain. */
final class ProductQuery
{
    public function __construct(private CapabilityResolver $capabilities) {}

    /**
     * @param  array<string, string|null>  $filters  `workspaceId` gives the own products of that workspace and the shared ones
     * @return LengthAwarePaginator<int, Product>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        $query = $this->visibleTo($user)
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->where(fn ($own) => $own->whereNull('workspace_id')->orWhere('workspace_id', $id)))
            ->when($filters['medicationId'] ?? null, fn ($q, $id) => $q->where('medication_id', $id))
            ->when($filters['category'] ?? null, fn ($q, $category) => $q->where('category', $category))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status));
        SearchTerm::apply($query, ['name', 'code'], $filters['search'] ?? null);

        return $query->orderBy('name')->orderBy('id')->paginate($perPage);
    }

    /**
     * @return Builder<Product>
     */
    public function visibleTo(User $user): Builder
    {
        return Product::query()->where(fn ($q) => $q->whereNull('workspace_id')
            ->orWhereIn('workspace_id', $this->capabilities->workspaceIdsWith($user, 'workspace.read')));
    }
}
