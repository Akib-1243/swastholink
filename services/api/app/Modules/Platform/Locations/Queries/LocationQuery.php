<?php

declare(strict_types=1);

namespace App\Modules\Platform\Locations\Queries;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Locations\Models\Location;
use App\Modules\Platform\Workspaces\Models\Workspace;
use App\Shared\Support\SearchTerm;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** Locations of the organizations whose workspaces the user may read. */
final class LocationQuery
{
    public function __construct(private CapabilityResolver $capabilities) {}

    /**
     * @param  array{organizationId?: string|null, facilityId?: string|null, status?: string|null, search?: string|null}  $filters
     * @return LengthAwarePaginator<int, Location>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        $query = $this->visibleTo($user)
            ->when($filters['organizationId'] ?? null, fn ($q, $id) => $q->where('organization_id', $id))
            ->when($filters['facilityId'] ?? null, fn ($q, $id) => $q->where('facility_id', $id))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status));
        SearchTerm::apply($query, ['name'], $filters['search'] ?? null);

        return $query->orderBy('name')->orderBy('id')->paginate($perPage);
    }

    /**
     * @return Builder<Location>
     */
    public function visibleTo(User $user): Builder
    {
        return Location::query()->with('area')->whereIn('organization_id', Workspace::query()->select('organization_id')
            ->whereNotNull('organization_id')->whereIn('id', $this->capabilities->workspaceIdsWith($user, 'workspace.read')));
    }
}
