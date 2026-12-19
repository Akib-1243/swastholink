<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\PurchaseOrders\Controllers;

use App\Modules\SupplyChain\PurchaseOrders\Enums\PurchaseOrderStatus;
use App\Modules\SupplyChain\PurchaseOrders\Models\PurchaseOrder;
use App\Modules\SupplyChain\PurchaseOrders\Policies\PurchaseOrderPolicy;
use App\Modules\SupplyChain\PurchaseOrders\Resources\PurchaseOrderResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The approved state changes of a purchase orders. */
final class PurchaseOrderController
{
    public function __construct(
        private PurchaseOrderPolicy $policy,
        private AuditService $audit,
    ) {}

    /** The record is approved. */
    public function approve(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->manage($user, $record), 403, 'You may not change this record.');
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
        abort_unless($this->policy->manage($user, $record), 403, 'You may not change this record.');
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
        abort_unless($this->policy->manage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), PurchaseOrderStatus::Cancelled);
        $this->audit->record($request, 'purchase_order.cancel', 'purchase_order', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    private function find(Request $request, string $id): PurchaseOrder
    {
        /** @var User $user */
        $user = $request->user();

        return PurchaseOrder::query()
            ->whereIn('workspace_id', $this->policy->readableWorkspaceIds($user))
            ->findOrFail($id);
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
