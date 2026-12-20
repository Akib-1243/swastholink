<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AIFeedback\Queries;

use App\Modules\Intelligence\AIFeedback\Models\AiFeedback;
use App\Modules\Intelligence\AIFeedback\Policies\AiFeedbackPolicy;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** The feedback rows the actor may read: their own, or all of them for AI governance. */
final class AiFeedbackQuery
{
    public function __construct(private AiFeedbackPolicy $policy) {}

    /**
     * @return Builder<AiFeedback>
     */
    public function visibleTo(User $user): Builder
    {
        $query = AiFeedback::query();

        if (! $this->policy->readsAll($user)) {
            $query->where('user_id', $user->id);
        }

        return $query;
    }

    /**
     * @return Builder<AiFeedback>
     */
    public function forOutput(User $user, string $outputId): Builder
    {
        return $this->visibleTo($user)->where('output_id', $outputId);
    }

    /**
     * @param  array{outputId?: string|null}  $filters
     * @return LengthAwarePaginator<int, AiFeedback>
     */
    public function paginate(User $user, array $filters, int $perPage = 20): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['outputId'] ?? null, fn (Builder $query, string $id) => $query->where('output_id', $id))
            ->orderByDesc('created_at')->orderByDesc('id')
            ->paginate($perPage);
    }
}
