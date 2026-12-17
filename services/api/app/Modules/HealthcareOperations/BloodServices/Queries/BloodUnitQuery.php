<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\BloodServices\Queries;

use App\Modules\HealthcareOperations\BloodServices\Models\BloodCrossmatch;
use App\Modules\HealthcareOperations\BloodServices\Models\BloodRequest;
use App\Modules\HealthcareOperations\BloodServices\Models\BloodUnit;
use App\Shared\Clinical\WorkspaceClinicalAccess;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** The blood records the actor may read. */
final class BloodUnitQuery
{
    public function __construct(private WorkspaceClinicalAccess $access) {}

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, BloodUnit>
     */
    public function paginateUnits(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleUnitsTo($user)
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->where('workspace_id', $id))
            ->orderByDesc('created_at')->orderByDesc('id')->paginate($perPage);
    }

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, BloodRequest>
     */
    public function paginateRequests(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleRequestsTo($user)
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->where('workspace_id', $id))
            ->orderByDesc('created_at')->orderByDesc('id')->paginate($perPage);
    }

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, BloodCrossmatch>
     */
    public function paginateCrossmatches(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleCrossmatchesTo($user)
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('created_at')->orderByDesc('id')->paginate($perPage);
    }

    /**
     * @return Builder<BloodUnit>
     */
    public function visibleUnitsTo(User $user): Builder
    {
        return BloodUnit::query()->whereIn('workspace_id', $this->access->readableWorkspaceIds($user));
    }

    /**
     * @return Builder<BloodRequest>
     */
    public function visibleRequestsTo(User $user): Builder
    {
        return BloodRequest::query()->whereIn('workspace_id', $this->access->readableWorkspaceIds($user));
    }

    /**
     * @return Builder<BloodCrossmatch>
     */
    public function visibleCrossmatchesTo(User $user): Builder
    {
        return BloodCrossmatch::query()->whereIn('request_id', function ($query) use ($user): void {
            $query->select('id')->from('blood_requests')
                ->whereIn('workspace_id', $this->access->readableWorkspaceIds($user));
        });
    }
}
