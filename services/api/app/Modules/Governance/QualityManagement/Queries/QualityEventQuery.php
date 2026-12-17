<?php

declare(strict_types=1);

namespace App\Modules\Governance\QualityManagement\Queries;

use App\Modules\Governance\IncidentManagement\Models\Incident;
use App\Modules\Governance\QualityManagement\Models\CorrectiveAction;
use App\Modules\Governance\QualityManagement\Models\QualityEvent;
use App\Modules\Governance\QualityManagement\Policies\QualityEventPolicy;
use App\Modules\Governance\RiskManagement\Models\RiskRegister;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** The quality events of the workspaces the actor may read. */
final class QualityEventQuery
{
    public function __construct(private QualityEventPolicy $policy) {}

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, QualityEvent>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->where('workspace_id', $id))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('occurred_at')->orderByDesc('id')->paginate($perPage);
    }

    /**
     * @return Builder<QualityEvent>
     */
    public function visibleTo(User $user): Builder
    {
        return QualityEvent::query()->whereIn('workspace_id', $this->policy->readableWorkspaceIds($user));
    }

    /**
     * The corrective actions the actor may act on.
     *
     * An action belongs to the workspace of the event, risk or incident it
     * answers, so it is read by the managers of that workspace.
     *
     * @return Builder<CorrectiveAction>
     */
    public function actionsVisibleTo(User $user): Builder
    {
        $workspaceIds = $this->policy->readableWorkspaceIds($user);

        return CorrectiveAction::query()->where(function (Builder $query) use ($workspaceIds): void {
            $query->whereIn('quality_event_id', QualityEvent::query()
                ->whereIn('workspace_id', $workspaceIds)
                ->select('id'));

            $query->orWhereIn('incident_id', Incident::query()
                ->whereIn('workspace_id', $workspaceIds)
                ->select('id'));

            $query->orWhereIn('risk_id', RiskRegister::query()
                ->whereIn('workspace_id', $workspaceIds)
                ->select('id'));
        });
    }
}
