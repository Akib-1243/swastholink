<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Controllers;

use App\Modules\Platform\Authorization\Actions\GrantTemporaryAccess;
use App\Modules\Platform\Authorization\Actions\RevokeTemporaryAccess;
use App\Modules\Platform\Authorization\Models\TemporaryAccessGrant;
use App\Modules\Platform\Authorization\Requests\GrantTemporaryAccessRequest;
use App\Modules\Platform\Authorization\Resources\TemporaryAccessGrantResource;
use App\Modules\Platform\Memberships\Models\Membership;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

final class TemporaryAccessController
{
    public function index(Request $request): JsonResponse
    {
        $workspace = $request->validate(['workspaceId' => 'required|uuid'])['workspaceId'];
        abort_unless($request->user()->can('create', [Membership::class, $workspace]), 403);
        $page = TemporaryAccessGrant::query()->where('workspace_id', $workspace)->with('user')
            ->orderByDesc('created_at')->orderBy('id')->paginate(min(50, max(1, $request->integer('perPage', 20))));

        return response()->json(['data' => TemporaryAccessGrantResource::collection($page->items())->resolve($request),
            'meta' => ['page' => $page->currentPage(), 'perPage' => $page->perPage(), 'total' => $page->total()]]);
    }

    public function store(GrantTemporaryAccessRequest $request, GrantTemporaryAccess $grant): JsonResponse
    {
        $input = $request->validated();
        $created = $grant->handle($request, $input['workspaceId'], (string) $input['userId'], $input['capabilityCode'],
            $input['reasonCode'], (int) $input['durationHours']);

        return response()->json((new TemporaryAccessGrantResource($created))->resolve($request), 201);
    }

    public function revoke(Request $request, string $id, RevokeTemporaryAccess $revoke): Response
    {
        abort_unless(Str::isUuid($id), 404);
        $revoke->handle($request, $id);

        return response()->noContent();
    }
}
