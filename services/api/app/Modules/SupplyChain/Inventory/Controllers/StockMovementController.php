<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Inventory\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\Inventory\Actions\CreateStockMovement;
use App\Modules\SupplyChain\Inventory\Queries\StockBalanceQuery;
use App\Modules\SupplyChain\Inventory\Queries\StockMovementQuery;
use App\Modules\SupplyChain\Inventory\Requests\StoreStockMovementRequest;
use App\Modules\SupplyChain\Inventory\Resources\StockBalanceResource;
use App\Modules\SupplyChain\Inventory\Resources\StockMovementResource;
use App\Modules\SupplyChain\Warehouses\Models\Warehouse;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class StockMovementController
{
    public function __construct(private StockBalanceQuery $balances, private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'workspaceId' => ['sometimes', 'nullable', 'uuid'],
            'warehouseId' => ['sometimes', 'nullable', 'uuid'],
            'productId' => ['sometimes', 'nullable', 'uuid'],
            'expiresBefore' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
        ]);

        return Page::response($request, $this->balances->paginate($this->user($request), $filters, Page::size($request)), StockBalanceResource::class);
    }

    public function show(Request $request, string $id, StockMovementQuery $movements): JsonResponse
    {
        $balance = $this->balances->visibleTo($this->user($request))->findOrFail($id);

        return response()->json([
            ...(new StockBalanceResource($balance))->resolve($request),
            'movements' => StockMovementResource::collection($movements->latest($balance))->resolve($request),
        ]);
    }

    public function store(StoreStockMovementRequest $request, CreateStockMovement $create): JsonResponse
    {
        $movement = $create->handle($request, $this->user($request));
        $this->audit->record($request, 'stock_movement.create', 'stock_movement', $movement->id, workspaceId: Warehouse::query()->whereKey($movement->warehouse_id)->value('workspace_id'));

        return response()->json((new StockMovementResource($movement))->resolve($request), 201);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }
}
