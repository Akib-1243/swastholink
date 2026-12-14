<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Controllers;

use App\Modules\Platform\Audit\Enums\AuditAction;
use App\Modules\Platform\Audit\Models\AuditEvent;
use App\Modules\Platform\Audit\Resources\AuditEventResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

final class AuditController
{
    public function __construct(private CapabilityResolver $permissions, private AuditService $audit) {}

    /** @return Builder<AuditEvent> */
    private function scope(Request $request, ?string $workspace): Builder
    {
        $query = AuditEvent::query();
        if ($this->permissions->hasPlatformCapability($request->user(), 'audit.read.scoped')) {
            return $query->when($workspace, fn ($q) => $q->where('workspace_id', $workspace));
        }
        abort_unless($workspace && $this->permissions->hasWorkspaceCapability($request->user(), $workspace, 'audit.read.workspace'), 403);

        return $query->where('workspace_id', $workspace)->whereIn('action', array_map(
            static fn (AuditAction $action): string => $action->value,
            array_filter(AuditAction::cases(), static fn (AuditAction $action): bool => $action->category() === 'business')
        ));
    }

    public function index(Request $request): JsonResponse
    {
        $rules = ['workspaceId' => 'sometimes|uuid', 'action' => ['sometimes', Rule::enum(AuditAction::class)],
            'outcome' => 'sometimes|in:success,denied,ignored,failure', 'page' => 'sometimes|integer|min:1|max:10000',
            'perPage' => 'sometimes|integer|min:1|max:50', 'from' => 'sometimes|date_format:Y-m-d', 'to' => 'sometimes|date_format:Y-m-d'];
        abort_if(array_diff_key($request->query(), $rules) !== [], 422);
        $input = $request->validate($rules);
        $workspace = $input['workspaceId'] ?? null;
        $query = $this->scope($request, $workspace);
        $end = isset($input['to']) ? Carbon::parse($input['to'], 'UTC')->endOfDay() : now();
        $start = isset($input['from']) ? Carbon::parse($input['from'], 'UTC') : $end->copy()->subDays(7);
        abort_if($start->gt($end) || $start->lt($end->copy()->subDays(30)), 422);
        $page = $query->whereBetween('occurred_at', [$start, $end])
            ->where(array_intersect_key($input, array_flip(['action', 'outcome'])))
            ->orderByDesc('occurred_at')->orderByDesc('id')->paginate((int) ($input['perPage'] ?? 20));
        $this->audit->record($request, 'audit.read', 'audit_event', workspaceId: $workspace);

        return response()->json(['data' => AuditEventResource::collection($page->items())->resolve($request),
            'meta' => ['page' => $page->currentPage(), 'perPage' => $page->perPage(), 'total' => $page->total()]]);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        abort_unless(Str::isUuid($id), 404);
        $workspace = $request->validate(['workspaceId' => 'sometimes|uuid'])['workspaceId'] ?? null;
        $event = $this->scope($request, $workspace)->findOrFail($id);
        $this->audit->record($request, 'audit.read', 'audit_event', $id, workspaceId: $workspace);

        return response()->json((new AuditEventResource($event))->resolve($request));
    }
}
