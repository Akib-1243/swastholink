<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Controllers;

use App\Modules\Platform\Audit\Models\SecurityEvent;
use App\Modules\Platform\Audit\Policies\SecurityEventPolicy;
use App\Modules\Platform\Audit\Resources\SecurityEventResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

final class SecurityEventController
{
    /** The signed-in person's own recent activity. */
    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return $this->activity($request, $user);
    }

    /** One account's recent activity, for platform auditors. */
    public function forAccount(Request $request, string $id, SecurityEventPolicy $policy, AuditService $audit): JsonResponse
    {
        // A malformed id can never match, and must not reach the uuid column.
        $subject = Str::isUuid($id) ? User::query()->find($id) : null;
        // Same answer for a missing account and a refused one.
        abort_unless($subject !== null && $policy->viewFor($request->user(), $subject), 403);
        $audit->record($request, 'audit.read', 'audit_event');

        return $this->activity($request, $subject);
    }

    private function activity(Request $request, User $subject): JsonResponse
    {
        $page = SecurityEvent::query()->causedBy($subject)
            ->paginate(min(100, max(1, $request->integer('perPage', 20))), ['*'], 'page', max(1, $request->integer('page', 1)));

        return response()->json([
            'data' => SecurityEventResource::collection($page->items())->resolve($request),
            'meta' => ['page' => $page->currentPage(), 'perPage' => $page->perPage(), 'total' => $page->total()],
        ]);
    }
}
