<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Suppliers\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\Suppliers\Actions\CreateSupplier;
use App\Modules\SupplyChain\Suppliers\Enums\SupplierStatus;
use App\Modules\SupplyChain\Suppliers\Models\Supplier;
use App\Modules\SupplyChain\Suppliers\Policies\SupplierPolicy;
use App\Modules\SupplyChain\Suppliers\Queries\SupplierQuery;
use App\Modules\SupplyChain\Suppliers\Requests\StoreSupplierRequest;
use App\Modules\SupplyChain\Suppliers\Requests\UpdateSupplierRequest;
use App\Modules\SupplyChain\Suppliers\Resources\SupplierResource;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The supplier records of a workspace: list, read, create, change and their steps. */
final class SupplierController
{
    public function __construct(
        private SupplierQuery $records,
        private SupplierPolicy $policy,
        private CreateSupplier $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, SupplierResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreSupplierRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add supplier records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), SupplierPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'supplier.create', 'supplier', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh(), 201);
    }

    public function update(UpdateSupplierRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $input = $request->validated();
        $changes = $this->create->columns($input);
        $this->policy->assertReferences($actor, $changes, SupplierPolicy::REFERENCES);
        $record->changeAtVersion($request->integer('version'), $changes);
        $this->audit->record($request, 'supplier.update', 'supplier', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh());
    }

    /** The record is approved. */
    public function approve(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->mayManage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), SupplierStatus::Approved);
        $this->audit->record($request, 'supplier.approve', 'supplier', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    /** The record is suspended. */
    public function suspend(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->mayManage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), SupplierStatus::Suspended);
        $this->audit->record($request, 'supplier.suspend', 'supplier', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    private function find(Request $request, string $id): Supplier
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, Supplier $record, int $status = 200): JsonResponse
    {
        return response()->json((new SupplierResource($record))->resolve($request), $status);
    }
}
