<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Warehouses\Queries;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\Warehouses\Models\Warehouse;
use App\Shared\Support\SearchTerm;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\ValidationException;

/** Every member of the workspace sees its warehouses. */
final class WarehouseQuery
{
    public function __construct(private CapabilityResolver $capabilities) {}

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, Warehouse>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        $query = $this->visibleTo($user)
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->where('workspace_id', $id))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status));
        SearchTerm::apply($query, ['name', 'code'], $filters['search'] ?? null);

        return $query->orderBy('name')->orderBy('id')->paginate($perPage);
    }

    /**
     * @return Builder<Warehouse>
     */
    public function visibleTo(User $user): Builder
    {
        return Warehouse::query()->whereIn('workspace_id', $this->capabilities->workspaceIdsWith($user, 'workspace.read'));
    }

    /** The warehouse a request body names. */
    public function named(User $user, string $id): Warehouse
    {
        return $this->visibleTo($user)->find($id) ?? throw ValidationException::withMessages(['warehouseId' => ['This warehouse was not found.']]);
    }
}
