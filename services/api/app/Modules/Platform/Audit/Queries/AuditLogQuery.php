<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Queries;

use App\Modules\Platform\Audit\Enums\AuditAction;
use App\Modules\Platform\Audit\Models\AuditEvent;
use App\Modules\Platform\Audit\Policies\AuditLogPolicy;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

/**
 * Audit events the reader is allowed to see.
 */
final class AuditLogQuery
{
    public function __construct(private AuditLogPolicy $policy) {}

    /**
     * Platform auditors see everything. Workspace owners see only the business
     * events of their own workspace, never personal security events.
     *
     * @return Builder<AuditEvent>
     */
    public function visibleTo(User $user, ?string $workspace): Builder
    {
        $query = AuditEvent::query();
        if ($this->policy->viewAll($user)) {
            return $query->when($workspace, fn ($q) => $q->where('workspace_id', $workspace));
        }
        abort_unless($workspace && $this->policy->viewWorkspace($user, $workspace), 403);

        return $query->where('workspace_id', $workspace)->whereIn('action', array_map(
            static fn (AuditAction $action): string => $action->value,
            array_filter(AuditAction::cases(), static fn (AuditAction $action): bool => $action->category() === 'business')
        ));
    }

    /**
     * The last seven days unless other dates are given; at most 30 days at once.
     *
     * @param  array<string, mixed>  $filters
     * @return Builder<AuditEvent>
     */
    public function filtered(User $user, array $filters): Builder
    {
        $query = $this->visibleTo($user, $filters['workspaceId'] ?? null);
        $end = isset($filters['to']) ? Carbon::parse($filters['to'], 'UTC')->endOfDay() : now();
        $start = isset($filters['from']) ? Carbon::parse($filters['from'], 'UTC') : $end->copy()->subDays(7);
        abort_if($start->gt($end) || $start->lt($end->copy()->subDays(30)), 422);

        return $query->whereBetween('occurred_at', [$start, $end])
            ->where(array_intersect_key($filters, array_flip(['action', 'outcome'])))
            ->orderByDesc('occurred_at')->orderByDesc('id');
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return LengthAwarePaginator<int, AuditEvent>
     */
    public function paginate(User $user, array $filters): LengthAwarePaginator
    {
        return $this->filtered($user, $filters)->paginate((int) ($filters['perPage'] ?? 20));
    }
}
