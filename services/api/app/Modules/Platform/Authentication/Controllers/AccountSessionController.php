<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Controllers;

use App\Modules\Platform\Audit\Models\AuditEvent;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authentication\Services\SessionPayloadService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class AccountSessionController
{
    private const RECENT_AUTH_WINDOW_SECONDS = 900;

    public function __construct(
        private readonly SessionPayloadService $sessions,
        private readonly AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $currentHandle = $this->sessions->ensureRevocationHandle($request);
        $currentSessionId = $request->session()->getId();

        if (config('session.driver') !== 'database') {
            return response()->json([
                [
                    'revocationHandle' => $currentHandle,
                    'deviceLabel' => $this->deviceLabel((string) ($request->userAgent() ?? '')),
                    'lastActiveAt' => now()->toIso8601ZuluString(),
                    'isCurrent' => true,
                ],
            ]);
        }

        $rows = DB::table((string) config('session.table', 'sessions'))
            ->where('user_id', $user->id)
            ->orderByDesc('last_activity')
            ->limit(50)
            ->get(['id', 'revocation_handle', 'user_agent', 'last_activity']);

        $items = [];
        foreach ($rows as $row) {
            $handle = is_string($row->revocation_handle) ? $row->revocation_handle : (string) Str::uuid();
            if (! is_string($row->revocation_handle)) {
                DB::table((string) config('session.table', 'sessions'))
                    ->where('id', $row->id)
                    ->update(['revocation_handle' => $handle]);
            }

            $items[] = [
                'revocationHandle' => $handle,
                'deviceLabel' => $this->deviceLabel((string) ($row->user_agent ?? '')),
                'lastActiveAt' => Carbon::createFromTimestamp((int) $row->last_activity)->toIso8601ZuluString(),
                'isCurrent' => $row->id === $currentSessionId,
            ];
        }

        return response()->json($items);
    }

    public function destroy(Request $request, string $handle): Response|JsonResponse
    {
        if (! $this->hasRecentAuth($request)) {
            return response()->json([
                'type' => 'about:blank',
                'title' => 'Access denied',
                'status' => 403,
                'detail' => 'Recent password confirmation is required to revoke sessions.',
            ], 403);
        }

        if (! Str::isUuid($handle)) {
            abort(404, 'Session not found.');
        }

        /** @var User $user */
        $user = $request->user();

        if (config('session.driver') === 'database') {
            $deleted = DB::table((string) config('session.table', 'sessions'))
                ->where('user_id', $user->id)
                ->where('revocation_handle', $handle)
                ->delete();

            if ($deleted === 0) {
                abort(404, 'Session not found.');
            }
        }

        $this->audit->record($request, 'auth.session.revoke', 'session', $handle, 'success', $user->id);

        return response()->noContent();
    }

    public function revokeOthers(Request $request): JsonResponse
    {
        if (! $this->hasRecentAuth($request)) {
            return response()->json([
                'type' => 'about:blank',
                'title' => 'Access denied',
                'status' => 403,
                'detail' => 'Recent password confirmation is required to revoke other sessions.',
            ], 403);
        }

        /** @var User $user */
        $user = $request->user();
        $nextEpoch = ((int) $user->session_epoch) + 1;
        $user->update(['session_epoch' => $nextEpoch]);
        $request->session()->put('session_epoch', $nextEpoch);

        $currentSessionId = $request->session()->getId();
        $revoked = 0;
        if (config('session.driver') === 'database') {
            $revoked = DB::table((string) config('session.table', 'sessions'))
                ->where('user_id', $user->id)
                ->where('id', '!=', $currentSessionId)
                ->delete();
        }

        $this->audit->record($request, 'auth.sessions.revoke_others', 'user', (string) $user->id, 'success', $user->id);

        return response()->json([
            'status' => 'ok',
            'revokedCount' => $revoked,
        ]);
    }

    public function securityActivity(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $perPage = min(max((int) $request->integer('perPage', 20), 1), 100);
        $page = max((int) $request->integer('page', 1), 1);

        $paginator = AuditEvent::query()
            ->where('actor_user_id', $user->id)
            ->orderByDesc('occurred_at')
            ->orderByDesc('id')
            ->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'data' => collect($paginator->items())->map(static fn (AuditEvent $event): array => [
                'id' => $event->id,
                'action' => $event->action,
                'outcome' => $event->outcome,
                'occurredAt' => $event->occurred_at->toIso8601ZuluString(),
                'reasonCode' => $event->reason_code,
            ])->values()->all(),
            'meta' => [
                'page' => $paginator->currentPage(),
                'perPage' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }

    private function hasRecentAuth(Request $request): bool
    {
        $confirmedAt = (int) $request->session()->get('auth.password_confirmed_at', 0);

        return $confirmedAt > 0 && (now()->timestamp - $confirmedAt) <= self::RECENT_AUTH_WINDOW_SECONDS;
    }

    private function deviceLabel(string $userAgent): string
    {
        if ($userAgent === '') {
            return 'Unknown device';
        }

        $browser = match (true) {
            str_contains($userAgent, 'Edg/') => 'Edge',
            str_contains($userAgent, 'Chrome/') => 'Chrome',
            str_contains($userAgent, 'Firefox/') => 'Firefox',
            str_contains($userAgent, 'Safari/') => 'Safari',
            default => 'Web client',
        };

        $os = match (true) {
            str_contains($userAgent, 'Windows') => 'Windows',
            str_contains($userAgent, 'Mac OS') => 'macOS',
            str_contains($userAgent, 'Android') => 'Android',
            str_contains($userAgent, 'iPhone') || str_contains($userAgent, 'iPad') => 'iOS',
            str_contains($userAgent, 'Linux') => 'Linux',
            default => 'Unknown OS',
        };

        return "{$browser} on {$os}";
    }
}
