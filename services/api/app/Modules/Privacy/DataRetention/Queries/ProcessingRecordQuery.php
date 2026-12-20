<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataRetention\Queries;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\DataRetention\Models\ProcessingRecord;
use App\Modules\Privacy\DataRetention\Policies\ProcessingRecordPolicy;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** The processing records the actor may read. */
final class ProcessingRecordQuery
{
    public function __construct(private ProcessingRecordPolicy $policy) {}

    /**
     * @return Builder<ProcessingRecord>
     */
    public function visibleTo(User $user): Builder
    {
        $workspaceIds = $this->policy->readableWorkspaceIds($user);
        $readsPlatform = $this->policy->readsPlatform($user);

        // An account with no managed workspace reads no records: an empty where closure would match every row.
        if ($workspaceIds === [] && ! $readsPlatform) {
            return ProcessingRecord::query()->whereRaw('1 = 0');
        }

        return ProcessingRecord::query()->where(function (Builder $query) use ($workspaceIds, $readsPlatform): void {
            if ($workspaceIds !== []) {
                $query->whereIn('workspace_id', $workspaceIds);
            }

            if ($readsPlatform) {
                $query->orWhereNull('workspace_id');
            }
        });
    }

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, ProcessingRecord>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['workspaceId'] ?? null, fn (Builder $q, string $id) => $q->where('workspace_id', $id))
            ->orderByDesc('created_at')->orderBy('id')
            ->paginate($perPage);
    }
}
