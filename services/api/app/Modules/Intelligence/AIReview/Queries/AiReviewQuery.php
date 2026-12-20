<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AIReview\Queries;

use App\Modules\Intelligence\AIReview\Models\AiReview;
use App\Modules\Intelligence\AIReview\Policies\AiReviewPolicy;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** The review rows the actor may read. */
final class AiReviewQuery
{
    public function __construct(private AiReviewPolicy $policy) {}

    /**
     * @return Builder<AiReview>
     */
    public function visibleTo(User $user): Builder
    {
        $query = AiReview::query();

        if (! $this->policy->readsAll($user)) {
            $query->where('reviewer_id', $user->id);
        }

        return $query;
    }

    public function forOutput(User $user, string $outputId): ?AiReview
    {
        /** @var AiReview|null $review */
        $review = $this->visibleTo($user)->where('output_id', $outputId)->first();

        return $review;
    }

    /**
     * @return LengthAwarePaginator<int, AiReview>
     */
    public function paginate(User $user, int $perPage = 20): LengthAwarePaginator
    {
        return $this->visibleTo($user)->orderByDesc('reviewed_at')->paginate($perPage);
    }
}
