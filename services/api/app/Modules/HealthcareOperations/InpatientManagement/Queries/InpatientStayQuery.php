<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\InpatientManagement\Queries;

use App\Modules\HealthcareOperations\InpatientManagement\Models\InpatientStay;
use App\Shared\Clinical\WorkspaceClinicalAccess;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** The inpatient stays the actor may read. */
final class InpatientStayQuery
{
    public function __construct(private WorkspaceClinicalAccess $access) {}

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, InpatientStay>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->where('workspace_id', $id))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('created_at')->orderByDesc('id')->paginate($perPage);
    }

    /**
     * @return Builder<InpatientStay>
     */
    public function visibleTo(User $user): Builder
    {
        return InpatientStay::query()->whereIn('workspace_id', $this->access->readableWorkspaceIds($user));
    }
}
