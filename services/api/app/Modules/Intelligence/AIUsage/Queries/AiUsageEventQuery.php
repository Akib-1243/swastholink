<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AIUsage\Queries;

use App\Modules\Intelligence\AIUsage\Models\AiUsageEvent;
use App\Modules\Intelligence\AIUsage\Policies\AiUsageEventPolicy;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** The usage events the actor may read. */
final class AiUsageEventQuery
{
    public function __construct(private AiUsageEventPolicy $policy) {}

    /**
     * @return Builder<AiUsageEvent>
     */
    public function visibleTo(User $user): Builder
    {
        $query = AiUsageEvent::query();

        if (! $this->policy->readsAll($user)) {
            $query->whereIn('ai_request_id', function ($sub) use ($user): void {
                $sub->select('id')->from('ai_requests')->where('requester_id', $user->id);
            });
        }

        return $query;
    }

    /**
     * @param  array{aiRequestId?: string|null}  $filters
     * @return LengthAwarePaginator<int, AiUsageEvent>
     */
    public function paginate(User $user, array $filters, int $perPage = 20): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['aiRequestId'] ?? null, fn (Builder $query, string $id) => $query->where('ai_request_id', $id))
            ->orderByDesc('occurred_at')->paginate($perPage);
    }
}
