<?php

declare(strict_types=1);

namespace App\Modules\Platform\Workspaces\Controllers;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Workspaces\Models\Workspace;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class WorkspaceController
{
    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $workspaces = Workspace::query()
            ->whereHas('memberships', fn ($q) => $q->where('user_id', $user->id)->where('status', 'active'))
            ->orderBy('name')
            ->orderBy('id')
            ->get();

        return response()->json($workspaces->map(static fn (Workspace $ws): array => [
            'id' => $ws->id,
            'name' => $ws->name,
            'status' => $ws->status,
            'organizationId' => $ws->organization_id,
        ])->values()->all());
    }
}
