<?php

declare(strict_types=1);

namespace App\Modules\Governance\RiskManagement\Queries;

use App\Modules\Governance\RiskManagement\Models\RiskRegister;
use App\Modules\Governance\RiskManagement\Policies\RiskRegisterPolicy;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** The risks the actor may read. */
final class RiskRegisterQuery
{
    public function __construct(private RiskRegisterPolicy $policy) {}

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, RiskRegister>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->where('workspace_id', $id))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('created_at')->orderByDesc('id')->paginate($perPage);
    }

    /**
     * @return Builder<RiskRegister>
     */
    public function visibleTo(User $user): Builder
    {
        $workspaceIds = $this->policy->readableWorkspaceIds($user);
        $readsPlatform = $this->policy->readsPlatformRisks($user);

        // An account with no readable workspace reads no records: an empty where closure would match every row.
        if ($workspaceIds === [] && ! $readsPlatform) {
            return RiskRegister::query()->whereRaw('1 = 0');
        }

        return RiskRegister::query()->where(function (Builder $query) use ($workspaceIds, $readsPlatform): void {
            if ($workspaceIds !== []) {
                $query->whereIn('workspace_id', $workspaceIds);
            }

            if ($readsPlatform) {
                $query->orWhereNull('workspace_id');
            }
        });
    }
}
