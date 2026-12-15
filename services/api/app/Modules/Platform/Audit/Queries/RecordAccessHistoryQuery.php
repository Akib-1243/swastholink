<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Queries;

use App\Modules\Platform\Audit\Models\AuditEvent;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Everything that happened to one record, newest first.
 */
final class RecordAccessHistoryQuery
{
    public function __construct(private AuditLogQuery $events) {}

    /**
     * @return LengthAwarePaginator<int, AuditEvent>
     */
    public function paginate(User $reader, string $targetType, string $targetId, ?string $workspace, int $perPage): LengthAwarePaginator
    {
        return $this->events->visibleTo($reader, $workspace)
            ->where('target_type', $targetType)->where('target_id', $targetId)
            ->orderByDesc('occurred_at')->orderByDesc('id')->paginate($perPage);
    }
}
