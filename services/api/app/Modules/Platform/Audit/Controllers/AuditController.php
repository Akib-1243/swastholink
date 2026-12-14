<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Controllers;

use App\Modules\Platform\Audit\Resources\AuditEventResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class AuditController
{
    public function __construct(
        private readonly CapabilityResolver $capabilities,
        private readonly AuditService $audit,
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

        $paginator = $this->audit->paginateAll($page, $perPage);

        return response()->json([
            'data' => AuditEventResource::collection($paginator->items())->resolve($request),
            'meta' => [
                'page' => $paginator->currentPage(),
                'perPage' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }
}
