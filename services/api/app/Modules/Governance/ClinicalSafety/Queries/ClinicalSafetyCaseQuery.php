<?php

declare(strict_types=1);

namespace App\Modules\Governance\ClinicalSafety\Queries;

use App\Modules\Governance\ClinicalSafety\Models\ClinicalSafetyCase;
use App\Modules\Governance\ClinicalSafety\Policies\ClinicalSafetyCasePolicy;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** The clinicians and managers of a workspace read its cases. */
final class ClinicalSafetyCaseQuery
{
    public function __construct(private ClinicalSafetyCasePolicy $policy) {}

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, ClinicalSafetyCase>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->where('workspace_id', $id))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('created_at')->orderByDesc('id')->paginate($perPage);
    }

    /**
     * @return Builder<ClinicalSafetyCase>
     */
    public function visibleTo(User $user): Builder
    {
        return ClinicalSafetyCase::query()->whereIn('workspace_id', $this->policy->readableWorkspaceIds($user));
    }
}
