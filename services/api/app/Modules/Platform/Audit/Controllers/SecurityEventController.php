<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Controllers;

use App\Modules\Platform\Audit\Resources\SecurityEventResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The signed-in person's own recent activity. */
final class SecurityEventController
{
    public function index(Request $request, AuditService $audit): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $page = $audit->forActor($user->id, max(1, $request->integer('page', 1)), min(100, max(1, $request->integer('perPage', 20))));

        return response()->json([
            'data' => SecurityEventResource::collection($page->items())->resolve($request),
            'meta' => ['page' => $page->currentPage(), 'perPage' => $page->perPage(), 'total' => $page->total()],
        ]);
    }
}
