<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Orders\Resources;

use App\Modules\HealthcareAccess\Orders\Models\AccessOrder;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin AccessOrder
 */
final class AccessOrderResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var AccessOrder $order */
        $order = $this->resource;

        return [
            'id' => $order->id,
            'version' => $order->version,
            'patientId' => $order->patient_id,
            'workspaceId' => $order->workspace_id,
            'orderedAt' => $order->ordered_at?->toIso8601ZuluString(),
            'currency' => $order->currency,
            'totalMinor' => $order->total_minor,
            'status' => $order->status,
            'items' => $order->items->map(fn ($item): array => [
                'id' => $item->id,
                'serviceId' => $item->service_id,
                'description' => $item->description,
                'quantity' => $item->quantity,
                'unitPriceMinor' => $item->unit_price_minor,
                'totalMinor' => $item->total_minor,
            ])->values()->all(),
            'createdAt' => $order->created_at?->toIso8601ZuluString(),
        ];
    }
}
