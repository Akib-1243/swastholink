<?php

declare(strict_types=1);

namespace App\Modules\Privacy\AccessGrants\Controllers;

use App\Modules\Privacy\AccessGrants\Resources\AccessGrantResource;
use App\Modules\Privacy\AccessGrants\Services\AccessGrantService;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * The access the signed-in patient has granted to other people.
 *
 * The registry approves list and read for this module. Creating and revoking
 * a grant stay with the consent module, because their request fields are not
 * settled yet.
 */
final class AccessGrantController
{
    public function __construct(private AccessGrantService $grants) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'status' => ['sometimes', 'nullable', 'in:requested,denied,active,revoked,expired'],
        ]);

        $page = $this->grants->paginate($request->user(), Page::size($request), $filters['status'] ?? null);

        return response()->json([
            'data' => AccessGrantResource::collection($page->items())->resolve($request),
            'meta' => ['page' => $page->currentPage(), 'perPage' => $page->perPage(), 'total' => $page->total()],
            'counts' => $this->grants->counts($request->user()),
        ]);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $grant = $this->grants->find($request->user(), $id);

        return response()->json((new AccessGrantResource($grant))->resolve($request));
    }
}
