<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\Dispatch\Resources;

use App\Modules\MedicalResponse\Dispatch\Models\DispatchEvent;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A dispatch event as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin DispatchEvent
 */
final class DispatchEventResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var DispatchEvent $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'requestId' => $record->request_id,
            'responseId' => $record->response_id,
            'dispatcherId' => $record->dispatcher_id,
            'eventType' => $record->event_type,
            'note' => $record->note,
            'occurredAt' => $record->occurred_at?->toIso8601ZuluString(),
            'createdAt' => $record->created_at,
        ];
    }
}
