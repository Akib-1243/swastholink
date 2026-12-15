<?php

declare(strict_types=1);

namespace App\Modules\Platform\Organizations\Controllers;

use App\Modules\Platform\Organizations\Policies\OrganizationPolicy;
use App\Modules\Platform\Organizations\Queries\OrganizationDirectoryQuery;
use App\Modules\Platform\Organizations\Resources\OrganizationDirectoryResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** Every organization, for platform administrators. Members use OrganizationController. */
final class OrganizationDirectoryController
{
    public function __construct(private OrganizationPolicy $policy, private OrganizationDirectoryQuery $directory) {}

    public function index(Request $request): JsonResponse
    {
        abort_unless($this->policy->administer($request->user()), 403);
        $filters = $request->validate(['q' => 'sometimes|nullable|string|max:100', 'status' => 'sometimes|in:active,suspended']);
        $page = $this->directory->paginate($filters['q'] ?? null, $filters['status'] ?? null, min(50, max(1, $request->integer('perPage', 20))));

        return response()->json(['data' => OrganizationDirectoryResource::collection($page->items())->resolve($request),
            'meta' => ['page' => $page->currentPage(), 'perPage' => $page->perPage(), 'total' => $page->total()]]);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        abort_unless($this->policy->administer($request->user()), 403);
        abort_unless(Str::isUuid($id), 404);

        return response()->json((new OrganizationDirectoryResource($this->directory->find($id)))->resolve($request));
    }
}
