<?php

declare(strict_types=1);

namespace App\Modules\Governance\AIGovernance\Queries;

use App\Modules\Governance\AIGovernance\Models\AiGovernanceReview;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/** The governance decisions recorded for the synthetic AI tasks. */
final class AiGovernanceReviewQuery
{
    /**
     * @return Collection<int, AiGovernanceReview>
     */
    public function forTask(string $task, int $limit = 50): Collection
    {
        return AiGovernanceReview::query()->where('task_type', $task)->orderByDesc('revision')->limit($limit)->get();
    }

    public function latestForTask(string $task): ?AiGovernanceReview
    {
        /** @var AiGovernanceReview|null $review */
        $review = AiGovernanceReview::query()->where('task_type', $task)->orderByDesc('revision')->first();

        return $review;
    }

    public function currentRevision(string $task): int
    {
        return (int) AiGovernanceReview::query()->where('task_type', $task)->max('revision');
    }

    public function findOrFail(string $id): AiGovernanceReview
    {
        /** @var AiGovernanceReview $review */
        $review = AiGovernanceReview::query()->findOrFail($id);

        return $review;
    }

    /**
     * @param  array{taskType?: string|null}  $filters
     * @return LengthAwarePaginator<int, AiGovernanceReview>
     */
    public function paginate(array $filters, int $perPage = 20): LengthAwarePaginator
    {
        return AiGovernanceReview::query()
            ->when($filters['taskType'] ?? null, fn (Builder $query, string $task) => $query->where('task_type', $task))
            ->orderByDesc('reviewed_at')->orderByDesc('revision')
            ->paginate($perPage);
    }
}
