<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Controllers;

use App\Modules\Platform\Audit\Queries\AuditLogQuery;
use App\Modules\Platform\Audit\Requests\FilterAuditLogsRequest;
use App\Modules\Platform\Audit\Resources\AuditEventResource;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

final class AuditController
{
    public function __construct(private AuditLogQuery $events, private AuditService $audit) {}

    public function index(FilterAuditLogsRequest $request): JsonResponse
    {
        $filters = $request->validated();
        $page = $this->events->paginate($request->user(), $filters);
        $this->audit->record($request, 'audit.read', 'audit_event', workspaceId: $filters['workspaceId'] ?? null);

        return response()->json(['data' => AuditEventResource::collection($page->items())->resolve($request),
            'meta' => ['page' => $page->currentPage(), 'perPage' => $page->perPage(), 'total' => $page->total()]]);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        abort_unless(Str::isUuid($id), 404);
        $workspace = $request->validate(['workspaceId' => 'sometimes|uuid'])['workspaceId'] ?? null;
        $event = $this->events->visibleTo($request->user(), $workspace)->findOrFail($id);
        $this->audit->record($request, 'audit.read', 'audit_event', $id, workspaceId: $workspace);

        return response()->json((new AuditEventResource($event))->resolve($request));
    }
}
