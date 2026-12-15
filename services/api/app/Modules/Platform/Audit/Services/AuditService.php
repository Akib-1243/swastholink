<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Services;

use App\Modules\Platform\Audit\Contracts\AuditLogger;
use App\Modules\Platform\Audit\Enums\AuditAction;
use App\Modules\Platform\Audit\Models\AuditEvent;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Throwable;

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
        ?string $roleCode = null,
    ): AuditEvent {
        $event = AuditAction::from($action);
        $id = $request->attributes->get('request_id');
        $requestId = is_string($id) && Str::isUuid($id) ? $id : (string) Str::uuid();
        if ($roleCode !== null && ! in_array($roleCode, ['platform_admin', 'platform_reviewer', 'audit_reader', 'workspace_owner', 'workspace_member', 'clinician'], true)) {
            throw new InvalidArgumentException('Unknown role.');
        }
        if ($event->target() !== $targetType || ! in_array($outcome, ['success', 'denied', 'ignored', 'failure'], true)
            || ($workspaceId !== null && ! Str::isUuid($workspaceId))
            || ($targetId !== null && ($targetType === 'user' ? ! ctype_digit($targetId) : ! Str::isUuid($targetId)))
            || ($reasonCode !== null && ! in_array($reasonCode, self::REASONS, true))) {
            throw new InvalidArgumentException('Invalid event metadata.');
        }
        if ($outcome === 'success' && $event !== AuditAction::AuditCorrection && DB::transactionLevel() < 1) {
            throw new \LogicException('Business audit requires a transaction.');
        }

        return AuditEvent::query()->create([
            'actor_user_id' => $event === AuditAction::AuthPasswordForgot || ($event === AuditAction::AuthLogin && $outcome === 'denied')
                ? null : ($actorUserId ?? $request->user()?->getKey()),
            'workspace_id' => $workspaceId,
            'role_code' => $roleCode,
            'action' => $action,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'outcome' => $outcome,
            'correlation_id' => $requestId,
            'request_id' => $requestId,
            'reason_code' => $reasonCode,
            'occurred_at' => now(),
        ]);
    }

    public const GOVERNANCE = ['policy_violation', 'security_review', 'user_request', 'resolved', 'cleanup', 'role_change', 'administrative'];

    private const REASONS = [...self::GOVERNANCE, 'invalid_token', 'invalid_signature', 'invalid_credentials', 'account_not_active',
        'nonexistent_or_inactive', 'verified_synthetic', 'incomplete', 'invalid_document', 'duplicate', 'expired', 'invalid_scope', 'incorrect_target', 'incorrect_outcome'];

    private const DENIALS_PER_MINUTE = 20;

    /**
     * Record only after the inner routing pipeline has rolled back.
     *
     * Rows are append-only, so each actor (or anonymous network) has a fixed budget;
     * anything beyond it is kept in the application log instead of the audit table.
     */
    public function denied(Request $request): void
    {
        try {
            $actor = $request->user()?->getKey();
            $key = 'audit-denied:'.($actor !== null ? 'user:'.$actor : 'network:'.$request->ip());
            if (RateLimiter::tooManyAttempts($key, self::DENIALS_PER_MINUTE)) {
                Log::warning('audit.denial_suppressed', ['request_id' => $request->attributes->get('request_id')]);

                return;
            }
            RateLimiter::hit($key);
            $this->record($request, 'access.denied', 'request', outcome: 'denied', reasonCode: 'invalid_scope');
        } catch (Throwable) {
            try {
                Log::error('audit.denial_write_failed', ['request_id' => $request->attributes->get('request_id')]);
            } catch (Throwable) {
                error_log('audit.denial_write_failed');
            }
        }
    }

    public function correct(AuditEvent $original, string $reason): AuditEvent
    {
        if (! in_array($reason, ['incorrect_target', 'incorrect_outcome'], true)) {
            throw new InvalidArgumentException('Invalid correction.');
        }

        $request = Request::create('/');

        return $this->record($request, 'audit.correction', 'audit_event', $original->id,
            workspaceId: $original->workspace_id, reasonCode: $reason);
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
}
