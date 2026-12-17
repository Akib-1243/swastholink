<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Inventory\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\Inventory\Actions\ApproveStockCount;
use App\Modules\SupplyChain\Inventory\Actions\CreateStockCount;
use App\Modules\SupplyChain\Inventory\Enums\StockCountStatus;
use App\Modules\SupplyChain\Inventory\Models\StockCount;
use App\Modules\SupplyChain\Inventory\Policies\StockMovementPolicy;
use App\Modules\SupplyChain\Inventory\Queries\StockCountQuery;
use App\Modules\SupplyChain\Inventory\Requests\StoreStockCountRequest;
use App\Modules\SupplyChain\Inventory\Resources\StockCountResource;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class StockCountController
{
    public function __construct(private StockCountQuery $counts, private StockMovementPolicy $policy, private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'workspaceId' => ['sometimes', 'nullable', 'uuid'],
            'warehouseId' => ['sometimes', 'nullable', 'uuid'],
            'status' => ['sometimes', 'nullable', Rule::enum(StockCountStatus::class)],
        ]);

        return Page::response($request, $this->counts->paginate($this->user($request), $filters, Page::size($request)), StockCountResource::class);
    }

    public function store(StoreStockCountRequest $request, CreateStockCount $create): JsonResponse
    {
        $count = $create->handle($request, $this->user($request));
        $this->audit->record($request, 'stock_count.create', 'stock_count', $count->id, workspaceId: $count->warehouse->workspace_id);

        return $this->respond($request, $count, 201);
    }

    public function submit(ChangeStatusRequest $request, string $countId): JsonResponse
    {
        $count = $this->find($request, $countId);
        $user = $this->user($request);
        abort_unless($count->counted_by === $user->id && $this->policy->count($user, $count->warehouse->workspace_id), 403, 'Only the person who counted can send it.');
        $count->step($request->integer('version'), StockCountStatus::Submitted);
        $this->audit->record($request, 'stock_count.submit', 'stock_count', $count->id, workspaceId: $count->warehouse->workspace_id);

        return $this->respond($request, $count);
    }

    public function approve(ChangeStatusRequest $request, string $countId, ApproveStockCount $approve): JsonResponse
    {
        $count = $this->find($request, $countId);
        $user = $this->user($request);
        abort_unless($count->counted_by !== $user->id && $this->policy->manage($user, $count->warehouse->workspace_id), 403, 'A manager who did not count approves it.');
        $approve->handle($count, $request->integer('version'), $user);
        $this->audit->record($request, 'stock_count.approve', 'stock_count', $count->id, workspaceId: $count->warehouse->workspace_id);

        return $this->respond($request, $count);
    }

    public function cancel(ChangeStatusRequest $request, string $countId): JsonResponse
    {
        $count = $this->find($request, $countId);
        $user = $this->user($request);
        abort_unless($count->counted_by === $user->id || $this->policy->manage($user, $count->warehouse->workspace_id), 403, 'Only the person who counted or a manager can cancel it.');
        $count->step($request->integer('version'), StockCountStatus::Cancelled);
        $this->audit->record($request, 'stock_count.cancel', 'stock_count', $count->id, workspaceId: $count->warehouse->workspace_id);

        return $this->respond($request, $count);
    }

    private function find(Request $request, string $id): StockCount
    {
        return $this->counts->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, StockCount $record, int $status = 200): JsonResponse
    {
        return response()->json((new StockCountResource($record))->resolve($request), $status);
    }
}
