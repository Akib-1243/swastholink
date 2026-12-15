<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Controllers;

use App\Modules\Platform\Audit\Resources\SecurityEventResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authentication\Actions\RevokeAllSessions;
use App\Modules\Platform\Authentication\Actions\RevokeSession;
use App\Modules\Platform\Authentication\Queries\LoginHistoryQuery;
use App\Modules\Platform\Authentication\Resources\SessionResource;
use App\Modules\Platform\Authentication\Services\DeviceService;
use App\Modules\Platform\Authentication\Services\SessionPolicy;
use App\Modules\Platform\Authentication\Services\SessionService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

final class SessionController
{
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
        if (! SessionPolicy::fresh($request)) {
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
        if (! SessionPolicy::fresh($request)) {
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

    public function history(Request $request, LoginHistoryQuery $history): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $page = $history->forUser($user, max(1, $request->integer('page', 1)), min(100, max(1, $request->integer('perPage', 20))));

        return response()->json([
            'data' => SecurityEventResource::collection($page->items())->resolve($request),
            'meta' => ['page' => $page->currentPage(), 'perPage' => $page->perPage(), 'total' => $page->total()],
        ]);
    }
}
