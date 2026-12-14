<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Controllers;

use App\Modules\Platform\Audit\Models\AuditEvent;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authentication\Actions\RevokeAllSessions;
use App\Modules\Platform\Authentication\Actions\RevokeSession;
use App\Modules\Platform\Authentication\Resources\SessionResource;
use App\Modules\Platform\Authentication\Services\DeviceService;
use App\Modules\Platform\Authentication\Services\SessionService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

final class SessionController
{
    private const RECENT_AUTH_WINDOW_SECONDS = 900;

    public function __construct(
        private readonly SessionService $sessions,
        private readonly AuditService $audit,
        private readonly DeviceService $devices,
        private readonly RevokeSession $revokeSession,
        private readonly RevokeAllSessions $revokeAllSessions,
    ) {}

    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $currentHandle = $this->sessions->ensureRevocationHandle($request);

        return response()->json(
            array_map(
                static fn (array $device): array => (new SessionResource($device))->resolve($request),
                $this->devices->forUser(
                    $user,
                    $request->session()->getId(),
                    $currentHandle,
                    (string) ($request->userAgent() ?? ''),
                ),
            ),
        );
    }

    public function destroy(Request $request, string $id): Response|JsonResponse
    {
        if (! $this->hasRecentAuth($request)) {
            return response()->json([
                'type' => 'about:blank',
                'title' => 'Access denied',
                'status' => 403,
                'detail' => 'Recent password confirmation is required to revoke sessions.',
            ], 403);
        }

        if (! Str::isUuid($id)) {
            abort(404, 'Session not found.');
        }

        /** @var User $user */
        $user = $request->user();

        if (! $this->revokeSession->handle($user, $id)) {
            abort(404, 'Session not found.');
        }

        $this->audit->record($request, 'auth.session.revoke', 'session', $id, 'success', $user->id);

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

        $revoked = $this->revokeAllSessions->handle($user, $request->session()->getId());
        $request->session()->put('session_epoch', (int) $user->session_epoch);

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

        $paginator = $this->audit->forActor($user->id, $page, $perPage);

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
}
