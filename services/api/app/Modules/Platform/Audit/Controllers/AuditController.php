<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Controllers;

use App\Modules\Platform\Audit\Models\AuditEvent;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class AuditController
{
    public function __construct(
        private readonly CapabilityResolver $capabilities,
    ) {}

    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        if (! $this->capabilities->hasPlatformCapability($user, 'audit.read.scoped')) {
            abort(403, 'Audit read capability required.');
        }

        $perPage = min(max((int) $request->integer('perPage', 20), 1), 100);
        $page = max((int) $request->integer('page', 1), 1);

        $paginator = AuditEvent::query()
            ->orderByDesc('occurred_at')
            ->orderByDesc('id')
            ->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'data' => collect($paginator->items())->map(static fn (AuditEvent $event): array => [
                'id' => $event->id,
                'action' => $event->action,
                'targetType' => $event->target_type,
                'targetId' => $event->target_id,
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
}
