<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\DischargeManagement\Queries;

use App\Modules\HealthcareOperations\DischargeManagement\Models\DischargeSummary;
use App\Shared\Clinical\WorkspaceClinicalAccess;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** The discharge summaries the actor may read. */
final class DischargeSummaryQuery
{
    public function __construct(private WorkspaceClinicalAccess $access) {}

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, DischargeSummary>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('created_at')->orderByDesc('id')->paginate($perPage);
    }

    /**
     * @return Builder<DischargeSummary>
     */
    public function visibleTo(User $user): Builder
    {
        return DischargeSummary::query()->whereIn('record_id', function ($query) use ($user): void {
            $query->select('id')->from('patient_records')
                ->whereIn('workspace_id', $this->access->readableWorkspaceIds($user));
        });
    }
}
