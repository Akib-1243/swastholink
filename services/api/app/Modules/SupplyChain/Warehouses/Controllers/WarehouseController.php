<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Warehouses\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\Warehouses\Actions\CreateWarehouse;
use App\Modules\SupplyChain\Warehouses\Actions\UpdateWarehouse;
use App\Modules\SupplyChain\Warehouses\Enums\WarehouseStatus;
use App\Modules\SupplyChain\Warehouses\Models\Warehouse;
use App\Modules\SupplyChain\Warehouses\Policies\WarehousePolicy;
use App\Modules\SupplyChain\Warehouses\Queries\WarehouseQuery;
use App\Modules\SupplyChain\Warehouses\Requests\StoreWarehouseRequest;
use App\Modules\SupplyChain\Warehouses\Requests\UpdateWarehouseRequest;
use App\Modules\SupplyChain\Warehouses\Resources\WarehouseResource;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class WarehouseController
{
    public function __construct(private WarehouseQuery $warehouses, private WarehousePolicy $policy, private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'workspaceId' => ['sometimes', 'nullable', 'uuid'],
            'status' => ['sometimes', 'nullable', Rule::enum(WarehouseStatus::class)],
            'search' => ['sometimes', 'nullable', 'string', 'max:100'],
        ]);

        return Page::response($request, $this->warehouses->paginate($this->user($request), $filters, Page::size($request)), WarehouseResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->warehouses->visibleTo($this->user($request))->findOrFail($id));
    }

    public function store(StoreWarehouseRequest $request, CreateWarehouse $create): JsonResponse
    {
        $warehouse = $create->handle($request);
        $this->audit->record($request, 'warehouse.create', 'warehouse', $warehouse->id, workspaceId: $warehouse->workspace_id);

        return $this->respond($request, $warehouse, 201);
    }

    public function update(UpdateWarehouseRequest $request, string $id, UpdateWarehouse $update): JsonResponse
    {
        $warehouse = $this->warehouses->visibleTo($this->user($request))->findOrFail($id);
        abort_unless($this->policy->manage($this->user($request), $warehouse->workspace_id), 403);
        $update->handle($request, $warehouse);
        $this->audit->record($request, 'warehouse.update', 'warehouse', $warehouse->id, workspaceId: $warehouse->workspace_id);

        return $this->respond($request, $warehouse);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, Warehouse $record, int $status = 200): JsonResponse
    {
        return response()->json((new WarehouseResource($record))->resolve($request), $status);
    }
}
