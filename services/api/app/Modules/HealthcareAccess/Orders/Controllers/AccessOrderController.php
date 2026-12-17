<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Orders\Controllers;

use App\Modules\HealthcareAccess\Orders\Actions\ChangeAccessOrderStatus;
use App\Modules\HealthcareAccess\Orders\Enums\AccessOrderStatus;
use App\Modules\HealthcareAccess\Orders\Models\AccessOrder;
use App\Modules\HealthcareAccess\Orders\Models\AccessOrderItem;
use App\Modules\HealthcareAccess\Orders\Requests\ChangeAccessOrderStatusRequest;
use App\Modules\HealthcareAccess\Orders\Requests\StoreOrderRequest;
use App\Modules\HealthcareAccess\Orders\Resources\AccessOrderResource;
use App\Modules\HealthcareAccess\Orders\Services\OrderService;
use App\Modules\Platform\Audit\Enums\AuditAction;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Http\Page;
use App\Shared\Http\Timestamp;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The signed-in patient's own orders. */
final class AccessOrderController
{
    public function __construct(private OrderService $orders, private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate(['status' => ['sometimes', 'nullable', 'in:draft,placed,accepted,completed,cancelled']]);
        $page = $this->orders->paginate($request->user(), Page::size($request), $filters['status'] ?? null);

        return Page::response($request, $page, AccessOrderResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $order = $this->orders->find($request->user(), $id);

        return response()->json((new AccessOrderResource($order))->resolve($request));
    }

    public function store(StoreOrderRequest $request): JsonResponse
    {
        // The patient may only order for their own profile.
        $patient = $this->orders->ownPatient($request->user());
        abort_unless($request->validated('patientId') === $patient->id, 403, 'You may only order for yourself.');

        $items = $request->validated('items');
        $total = 0;
        foreach ($items as $item) {
            $total += $item['quantity'] * $item['unitPriceMinor'];
        }

        $order = AccessOrder::query()->create([
            'patient_id' => $patient->id,
            'workspace_id' => $request->validated('workspaceId'),
            'ordered_at' => Timestamp::from($request, 'orderedAt') ?? now(),
            'currency' => 'BDT',
            'total_minor' => $total,
            'status' => AccessOrderStatus::Placed->value,
        ]);

        foreach ($items as $item) {
            AccessOrderItem::query()->create([
                'order_id' => $order->id,
                'service_id' => $item['serviceId'] ?? null,
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'unit_price_minor' => $item['unitPriceMinor'],
                'total_minor' => $item['quantity'] * $item['unitPriceMinor'],
            ]);
        }
        $this->audit->record($request, 'clinical.care.write', 'care_operation', $order->id, workspaceId: $order->workspace_id);

        return response()->json((new AccessOrderResource($order->refresh()->load('items')))->resolve($request), 201);
    }

    /** The order is sent to the provider. */
    public function place(ChangeAccessOrderStatusRequest $request, string $id, ChangeAccessOrderStatus $change): JsonResponse
    {
        return $this->transition($request, $id, $change, AccessOrderStatus::Placed);
    }

    /** The provider accepts the order. */
    public function accept(ChangeAccessOrderStatusRequest $request, string $id, ChangeAccessOrderStatus $change): JsonResponse
    {
        return $this->transition($request, $id, $change, AccessOrderStatus::Accepted);
    }

    /** The order has been supplied. */
    public function complete(ChangeAccessOrderStatusRequest $request, string $id, ChangeAccessOrderStatus $change): JsonResponse
    {
        return $this->transition($request, $id, $change, AccessOrderStatus::Completed);
    }

    /** The order will not go ahead. */
    public function cancel(ChangeAccessOrderStatusRequest $request, string $id, ChangeAccessOrderStatus $change): JsonResponse
    {
        return $this->transition($request, $id, $change, AccessOrderStatus::Cancelled);
    }

    private function transition(ChangeAccessOrderStatusRequest $request, string $id, ChangeAccessOrderStatus $change, AccessOrderStatus $status): JsonResponse
    {
        $order = $change->handle($request, $this->orders->findForChange($request->user(), $id), $status);

        $this->audit->record($request,
            match ($status) {
                AccessOrderStatus::Placed => AuditAction::AccessOrderPlaced->value,
                AccessOrderStatus::Accepted => AuditAction::AccessOrderAccepted->value,
                AccessOrderStatus::Completed => AuditAction::AccessOrderCompleted->value,
                AccessOrderStatus::Cancelled => AuditAction::AccessOrderCancelled->value,
                default => throw new \LogicException('Unexpected access order status: '.$status->value),
            },
            'access_order', $order->id,
            workspaceId: $order->workspace_id);

        return response()->json((new AccessOrderResource($order->refresh()->load('items')))->resolve($request));
    }
}
