<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Orders\Controllers;

use App\Modules\HealthcareAccess\Orders\Models\AccessOrder;
use App\Modules\HealthcareAccess\Orders\Models\AccessOrderItem;
use App\Modules\HealthcareAccess\Orders\Requests\StoreOrderRequest;
use App\Modules\HealthcareAccess\Orders\Resources\AccessOrderResource;
use App\Modules\HealthcareAccess\Orders\Services\OrderService;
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
        $filters = $request->validate(['status' => ['sometimes', 'nullable', 'in:placed,accepted,fulfilled,cancelled']]);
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
            'status' => 'placed',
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
}
