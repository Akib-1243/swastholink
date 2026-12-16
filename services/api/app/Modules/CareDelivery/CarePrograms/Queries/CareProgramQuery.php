<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CarePrograms\Queries;

use App\Modules\CareDelivery\CarePrograms\Models\CareProgram;
use App\Modules\CareDelivery\CarePrograms\Policies\CareProgramPolicy;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Support\SearchTerm;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

final class CareProgramQuery
{
    public function __construct(private CareProgramPolicy $policy) {}

    /**
     * @param  array{search?: string|null, workspaceId?: string|null, status?: string|null}  $filters
     * @return LengthAwarePaginator<int, CareProgram>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        $query = $this->visibleTo($user)
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->where('workspace_id', $id))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status));
        SearchTerm::apply($query, ['name'], $filters['search'] ?? null);

        return $query->orderBy('name')->orderBy('id')->paginate($perPage);
    }

    /**
     * @return Builder<CareProgram>
     */
    public function visibleTo(User $user): Builder
    {
        return CareProgram::query()->whereIn('workspace_id', $this->policy->readableWorkspaces($user));
    }
}
