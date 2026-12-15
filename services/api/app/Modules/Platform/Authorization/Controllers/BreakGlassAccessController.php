<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Controllers;

use App\Modules\Platform\Authorization\Actions\RequestBreakGlassAccess;
use App\Modules\Platform\Authorization\Actions\TerminateBreakGlassAccess;
use App\Modules\Platform\Authorization\Policies\BreakGlassAccessPolicy;
use App\Modules\Platform\Authorization\Requests\RequestBreakGlassAccessRequest;
use App\Modules\Platform\Authorization\Resources\BreakGlassAccessResource;
use App\Modules\Platform\Authorization\Services\BreakGlassAccessService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

/** Emergency access. Every route answers 404 while the feature is off. */
final class BreakGlassAccessController
{
    public function index(Request $request, BreakGlassAccessService $emergency, BreakGlassAccessPolicy $policy): JsonResponse
    {
        $emergency->ensureEnabled();
        $workspace = $request->validate(['workspaceId' => 'required|uuid'])['workspaceId'];
        abort_unless($policy->review($request->user(), $workspace), 403);
        $page = $emergency->paginate($workspace, min(50, max(1, $request->integer('perPage', 20))));

        return response()->json(['data' => BreakGlassAccessResource::collection($page->items())->resolve($request),
            'meta' => ['page' => $page->currentPage(), 'perPage' => $page->perPage(), 'total' => $page->total()]]);
    }

    public function store(RequestBreakGlassAccessRequest $request, RequestBreakGlassAccess $open): JsonResponse
    {
        $input = $request->validated();
        $access = $open->handle($request, $input['workspaceId'], $input['reasonCode'], $input['justification'], (int) $input['durationMinutes']);

        return response()->json((new BreakGlassAccessResource($access))->resolve($request), 201);
    }

    public function end(Request $request, string $id, TerminateBreakGlassAccess $end): Response
    {
        abort_unless(Str::isUuid($id), 404);
        $end->handle($request, $id);

        return response()->noContent();
    }
}
