<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Controllers;

use App\Modules\Platform\Audit\Actions\ExportAuditTrail;
use App\Modules\Platform\Audit\Queries\RecordAccessHistoryQuery;
use App\Modules\Platform\Audit\Requests\FilterAuditLogsRequest;
use App\Modules\Platform\Audit\Resources\AuditLogResource;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Exports and the history of one record. AuditController lists and opens events. */
final class AuditLogController
{
    public function export(FilterAuditLogsRequest $request, ExportAuditTrail $export): JsonResponse
    {
        return response()->json($export->handle($request, $request->validated()));
    }

    public function history(Request $request, RecordAccessHistoryQuery $history, AuditService $audit): JsonResponse
    {
        $input = $request->validate([
            'targetType' => 'required|string|max:80', 'targetId' => 'required|string|max:120',
            'workspaceId' => 'sometimes|uuid', 'perPage' => 'sometimes|integer|min:1|max:50',
        ]);
        $workspace = $input['workspaceId'] ?? null;
        $page = $history->paginate($request->user(), $input['targetType'], $input['targetId'], $workspace, (int) ($input['perPage'] ?? 20));
        $audit->record($request, 'audit.read', 'audit_event', workspaceId: $workspace);

        return response()->json(['data' => AuditLogResource::collection($page->items())->resolve($request),
            'meta' => ['page' => $page->currentPage(), 'perPage' => $page->perPage(), 'total' => $page->total()]]);
    }
}
