<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\AdmissionManagement\Queries;

use App\Modules\HealthcareOperations\AdmissionManagement\Models\AdmissionRequest;
use App\Shared\Clinical\WorkspaceClinicalAccess;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** The admission requests the actor may read. */
final class AdmissionRequestQuery
{
    public function __construct(private WorkspaceClinicalAccess $access) {}

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, AdmissionRequest>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->where('workspace_id', $id))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('created_at')->orderByDesc('id')->paginate($perPage);
    }

    /**
     * @return Builder<AdmissionRequest>
     */
    public function visibleTo(User $user): Builder
    {
        return AdmissionRequest::query()->whereIn('workspace_id', $this->access->readableWorkspaceIds($user));
    }
}
