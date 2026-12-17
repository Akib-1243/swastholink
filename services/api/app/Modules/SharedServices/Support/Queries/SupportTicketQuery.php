<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Support\Queries;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Support\Models\SupportTicket;
use App\Modules\SharedServices\Support\Policies\SupportTicketPolicy;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** A user sees their own tickets. Support staff see all. */
final class SupportTicketQuery
{
    public function __construct(private SupportTicketPolicy $policy) {}

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, SupportTicket>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        $query = $this->visibleTo($user);
        foreach (['status', 'priority', 'category'] as $filter) {
            $query->when($filters[$filter] ?? null, fn ($q, $value) => $q->where($filter, $value));
        }

        return $query->orderByDesc('created_at')->orderByDesc('id')->paginate($perPage);
    }

    /**
     * @return Builder<SupportTicket>
     */
    public function visibleTo(User $user): Builder
    {
        return SupportTicket::query()->with('requester')->when(! $this->policy->staff($user), fn ($q) => $q->where('requester_id', $user->id));
    }
}
