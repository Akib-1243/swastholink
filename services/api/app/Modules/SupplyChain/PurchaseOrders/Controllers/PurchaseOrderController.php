<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\PurchaseOrders\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\PurchaseOrders\Actions\CreatePurchaseOrder;
use App\Modules\SupplyChain\PurchaseOrders\Enums\PurchaseOrderStatus;
use App\Modules\SupplyChain\PurchaseOrders\Models\PurchaseOrder;
use App\Modules\SupplyChain\PurchaseOrders\Policies\PurchaseOrderPolicy;
use App\Modules\SupplyChain\PurchaseOrders\Queries\PurchaseOrderQuery;
use App\Modules\SupplyChain\PurchaseOrders\Requests\StorePurchaseOrderRequest;
use App\Modules\SupplyChain\PurchaseOrders\Resources\PurchaseOrderResource;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The purchase order records of a workspace: list, read, create and their steps. */
final class PurchaseOrderController
{
    public function __construct(
        private PurchaseOrderQuery $records,
        private PurchaseOrderPolicy $policy,
        private CreatePurchaseOrder $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, PurchaseOrderResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StorePurchaseOrderRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add purchase order records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), PurchaseOrderPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'purchase_order.create', 'purchase_order', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh(), 201);
    }

    /** The record is approved. */
    public function approve(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->mayManage($user, $record), 403, 'You may not change this record.');
        abort_unless($this->policy->separatesDuties($record, $user->id), 403, 'The person who raised the order may not approve it.');
        $record->step($request->integer('version'), PurchaseOrderStatus::Approved, fn (): array => [
            'approved_by' => $user->id,
        ]);
        $this->audit->record($request, 'purchase_order.approve', 'purchase_order', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    /** The record is sent. */
    public function send(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->mayManage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), PurchaseOrderStatus::Sent, fn (): array => [
            'ordered_at' => now(),
        ]);
        $this->audit->record($request, 'purchase_order.send', 'purchase_order', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    /** The record is withdrawn. */
    public function cancel(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->mayManage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), PurchaseOrderStatus::Cancelled);
        $this->audit->record($request, 'purchase_order.cancel', 'purchase_order', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    private function find(Request $request, string $id): PurchaseOrder
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, PurchaseOrder $record, int $status = 200): JsonResponse
    {
        return response()->json((new PurchaseOrderResource($record))->resolve($request), $status);
    }
}
