<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticProcessing\Resources;

use App\Modules\Diagnostics\DiagnosticProcessing\Models\DiagnosticProcessingEvent;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class DiagnosticProcessingEventResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var DiagnosticProcessingEvent $event */
        $event = $this->resource;

        return [
            'id' => $event->id,
            'orderId' => $event->item->order_id,
            'orderItemId' => $event->order_item_id,
            'testName' => $event->item->test->name,
            'patientId' => $event->patientId(),
            'workspaceId' => $event->workspaceId(),
            'step' => $event->step,
            'outcome' => $event->outcome->value,
            'note' => $event->note,
            'occurredAt' => $event->occurred_at->toIso8601ZuluString(),
            'recordedByProfessionalId' => $event->actor?->professional?->id,
            'createdAt' => $event->created_at?->toIso8601ZuluString(),
        ];
    }
}
