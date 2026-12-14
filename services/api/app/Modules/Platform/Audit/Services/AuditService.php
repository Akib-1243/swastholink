<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Services;

use App\Modules\Platform\Audit\Contracts\AuditLogger;
use App\Modules\Platform\Audit\Models\AuditEvent;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

final class AuditService implements AuditLogger
{
    public function record(
        Request $request,
        string $action,
        string $targetType,
        ?string $targetId = null,
        string $outcome = 'success',
        ?int $actorUserId = null,
        ?string $workspaceId = null,
        ?string $reasonCode = null,
    ): AuditEvent {
        $requestId = (string) ($request->attributes->get('request_id') ?? Str::uuid());

        return AuditEvent::query()->create([
            'actor_user_id' => $actorUserId ?? $request->user()?->getKey(),
            'workspace_id' => $workspaceId,
            'action' => $action,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'outcome' => $outcome,
            'correlation_id' => $requestId,
            'request_id' => $requestId,
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) ($request->userAgent() ?? ''), 500, ''),
            'reason_code' => $reasonCode,
            'occurred_at' => now(),
        ]);
    }

    /**
     * Record an action outside of an HTTP request context (queue jobs, console commands).
     */
    public function recordStandalone(
        string $action,
        string $targetType,
        ?string $targetId = null,
        string $outcome = 'success',
        ?int $actorUserId = null,
        ?string $workspaceId = null,
        ?string $reasonCode = null,
    ): AuditEvent {
        $requestId = (string) Str::uuid();

        return AuditEvent::query()->create([
            'actor_user_id' => $actorUserId,
            'workspace_id' => $workspaceId,
            'action' => $action,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'outcome' => $outcome,
            'correlation_id' => $requestId,
            'request_id' => $requestId,
            'ip_address' => null,
            'user_agent' => null,
            'reason_code' => $reasonCode,
            'occurred_at' => now(),
        ]);
    }

    /**
     * @return LengthAwarePaginator<int, AuditEvent>
     */
    public function forActor(int $userId, int $page = 1, int $perPage = 20): LengthAwarePaginator
    {
        return AuditEvent::query()
            ->where('actor_user_id', $userId)
            ->orderByDesc('occurred_at')
            ->orderByDesc('id')
            ->paginate($perPage, ['*'], 'page', $page);
    }

    /**
     * @return LengthAwarePaginator<int, AuditEvent>
     */
    public function paginateAll(int $page = 1, int $perPage = 20): LengthAwarePaginator
    {
        return AuditEvent::query()
            ->orderByDesc('occurred_at')
            ->orderByDesc('id')
            ->paginate($perPage, ['*'], 'page', $page);
    }
}
