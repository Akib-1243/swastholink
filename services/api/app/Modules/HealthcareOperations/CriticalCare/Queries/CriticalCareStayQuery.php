<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\CriticalCare\Queries;

use App\Modules\HealthcareOperations\CriticalCare\Models\CriticalCareStay;
use App\Shared\Clinical\WorkspaceClinicalAccess;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** The critical care stays the actor may read. */
final class CriticalCareStayQuery
{
    public function __construct(private WorkspaceClinicalAccess $access) {}

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, CriticalCareStay>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('created_at')->orderByDesc('id')->paginate($perPage);
    }

    /**
     * @return Builder<CriticalCareStay>
     */
    public function visibleTo(User $user): Builder
    {
        return CriticalCareStay::query()->whereIn('stay_id', function ($query) use ($user): void {
            $query->select('id')->from('inpatient_stays')
                ->whereIn('workspace_id', $this->access->readableWorkspaceIds($user));
        });
    }
}
