<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\QueueManagement\Resources;

use App\Modules\HealthcareOperations\QueueManagement\Models\QueueTicket;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin QueueTicket
 */
final class QueueTicketResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var QueueTicket $ticket */
        $ticket = $this->resource;

        return [
            'id' => $ticket->id,
            'version' => $ticket->version,
            'workspaceId' => $ticket->workspace_id,
            'departmentId' => $ticket->department_id,
            'patientId' => $ticket->patient_id,
            'appointmentId' => $ticket->appointment_id,
            'checkInPointId' => $ticket->check_in_point_id,
            'serviceDate' => $ticket->service_date?->toIso8601ZuluString(),
            'ticketNumber' => $ticket->ticket_number,
            'priority' => $ticket->priority,
            'status' => $ticket->status->value,
            'checkedInAt' => $ticket->checked_in_at?->toIso8601ZuluString(),
            'calledAt' => $ticket->called_at?->toIso8601ZuluString(),
            'finishedAt' => $ticket->finished_at?->toIso8601ZuluString(),
            'createdAt' => $ticket->created_at?->toIso8601ZuluString(),
        ];
    }
}
