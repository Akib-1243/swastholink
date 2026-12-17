<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Conversations\Queries;

use App\Modules\Intelligence\Conversations\Models\AiConversation;
use App\Modules\Intelligence\Conversations\Policies\AiConversationPolicy;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** The conversations the actor may read. */
final class AiConversationQuery
{
    public function __construct(private AiConversationPolicy $policy) {}

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, AiConversation>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->where('workspace_id', $id))
            ->orderByDesc('created_at')->orderByDesc('id')->paginate($perPage);
    }

    /**
     * @return Builder<AiConversation>
     */
    public function visibleTo(User $user): Builder
    {
        return $this->policy->readableConversations($user);
    }
}
