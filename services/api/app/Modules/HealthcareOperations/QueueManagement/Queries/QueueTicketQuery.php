<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\QueueManagement\Queries;

use App\Modules\HealthcareOperations\QueueManagement\Models\QueueTicket;
use App\Shared\Clinical\WorkspaceClinicalAccess;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** The queue tickets the actor may read. */
final class QueueTicketQuery
{
    public function __construct(private WorkspaceClinicalAccess $access) {}

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, QueueTicket>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->where('workspace_id', $id))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['departmentId'] ?? null, fn ($q, $id) => $q->where('department_id', $id))
            ->orderByDesc('created_at')->orderByDesc('id')->paginate($perPage);
    }

    /**
     * @return Builder<QueueTicket>
     */
    public function visibleTo(User $user): Builder
    {
        return QueueTicket::query()->whereIn('workspace_id', $this->access->readableWorkspaceIds($user));
    }
}
