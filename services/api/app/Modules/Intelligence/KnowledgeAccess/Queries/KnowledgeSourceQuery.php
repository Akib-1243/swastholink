<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\KnowledgeAccess\Queries;

use App\Modules\Intelligence\KnowledgeAccess\Models\KnowledgeSource;
use App\Modules\Intelligence\KnowledgeAccess\Policies\KnowledgeSourcePolicy;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/**
 * The sources the actor may read.
 *
 * A workspace source is read by that workspace's managers. A platform source,
 * which belongs to no workspace, is read by the platform administrators.
 */
final class KnowledgeSourceQuery
{
    public function __construct(private KnowledgeSourcePolicy $policy) {}

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, KnowledgeSource>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->where('workspace_id', $id))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['documentId'] ?? null, fn ($q, $id) => $q->where('document_id', $id))
            ->orderByDesc('created_at')->orderByDesc('id')->paginate($perPage);
    }

    /**
     * @return Builder<KnowledgeSource>
     */
    public function visibleTo(User $user): Builder
    {
        $workspaceIds = $this->policy->readableWorkspaceIds($user);
        $readsPlatform = $this->policy->readsPlatformSources($user);

        return KnowledgeSource::query()->where(function (Builder $query) use ($workspaceIds, $readsPlatform): void {
            if ($workspaceIds !== []) {
                $query->whereIn('workspace_id', $workspaceIds);
            }

            if ($readsPlatform) {
                $query->orWhereNull('workspace_id');
            }
        });
    }
}
