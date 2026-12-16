<?php

declare(strict_types=1);

namespace App\Modules\Platform\Configuration\Queries;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Configuration\Models\WorkspaceSetting;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** Settings of the workspaces the user manages. */
final class WorkspaceSettingQuery
{
    public function __construct(private CapabilityResolver $capabilities) {}

    /**
     * @param  array{workspaceId?: string|null}  $filters
     * @return LengthAwarePaginator<int, WorkspaceSetting>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->where('workspace_id', $id))
            ->orderBy('setting_key')->orderBy('id')->paginate($perPage);
    }

    /**
     * @return Builder<WorkspaceSetting>
     */
    public function visibleTo(User $user): Builder
    {
        return WorkspaceSetting::query()->whereIn('workspace_id', $this->capabilities->workspaceIdsWith($user, 'workspace.manage'));
    }
}
