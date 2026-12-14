<?php

declare(strict_types=1);

namespace App\Modules\Platform\Memberships\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Models\Membership;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class MembershipController
{
    public function __construct(
        private readonly CapabilityResolver $capabilities,
        private readonly AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $perPage = min(max((int) $request->integer('perPage', 20), 1), 100);
        $page = max((int) $request->integer('page', 1), 1);

        $paginator = Membership::query()
            ->where('user_id', $user->id)
            ->with(['roles', 'workspace'])
            ->orderByDesc('created_at')
            ->orderBy('id')
            ->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'data' => collect($paginator->items())->map(static fn (Membership $m): array => [
                'id' => $m->id,
                'workspaceId' => $m->workspace_id,
                'workspaceName' => $m->workspace !== null ? $m->workspace->name : '',
                'userId' => (string) $m->user_id,
                'status' => $m->status,
                'roles' => $m->roles->pluck('code')->values()->all(),
            ])->values()->all(),
            'meta' => [
                'page' => $paginator->currentPage(),
                'perPage' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }

    public function revoke(Request $request, string $id): JsonResponse
    {
        if (! Str::isUuid($id)) {
            abort(404, 'Membership not found.');
        }

        $validated = $request->validate([
            'reasonCode' => ['required', 'string', 'max:100'],
        ]);

        /** @var User $actor */
        $actor = $request->user();
        $membership = Membership::query()->with('roles')->find($id);

        if (! $membership instanceof Membership) {
            abort(404, 'Membership not found.');
        }

        if (! $this->capabilities->hasWorkspaceCapability($actor, $membership->workspace_id, 'membership.manage')) {
            abort(403, 'Not authorized to manage memberships in this workspace.');
        }

        $updated = DB::transaction(function () use ($membership): Membership {
            /** @var Membership $locked */
            $locked = Membership::query()->with('roles')->lockForUpdate()->findOrFail($membership->id);

            $isOwner = $locked->roles->contains('code', 'workspace_owner');
            if ($isOwner) {
                $activeOwnerCount = Membership::query()
                    ->where('workspace_id', $locked->workspace_id)
                    ->where('status', 'active')
                    ->whereHas('roles', fn ($q) => $q->where('code', 'workspace_owner'))
                    ->lockForUpdate()
                    ->count();

                if ($activeOwnerCount <= 1) {
                    abort(409, 'Cannot revoke the last active workspace owner.');
                }
            }

            $locked->update(['status' => 'revoked']);

            return $locked->refresh()->load('roles', 'workspace');
        });

        $this->audit->record($request, 'membership.revoke', 'membership', $updated->id, 'success', $actor->id, $updated->workspace_id, (string) $validated['reasonCode']);

        return response()->json([
            'id' => $updated->id,
            'workspaceId' => $updated->workspace_id,
            'workspaceName' => $updated->workspace !== null ? $updated->workspace->name : '',
            'userId' => (string) $updated->user_id,
            'status' => $updated->status,
            'roles' => $updated->roles->pluck('code')->values()->all(),
        ]);
    }
}
