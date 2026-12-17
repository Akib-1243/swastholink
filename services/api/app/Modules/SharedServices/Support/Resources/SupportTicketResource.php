<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Support\Resources;

use App\Modules\SharedServices\Support\Models\SupportMessage;
use App\Modules\SharedServices\Support\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class SupportTicketResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var SupportTicket $ticket */
        $ticket = $this->resource;

        return [
            'id' => $ticket->id,
            'ticketNumber' => $ticket->ticket_number,
            'workspaceId' => $ticket->workspace_id,
            'category' => $ticket->category->value,
            'subject' => $ticket->subject,
            'priority' => $ticket->priority->value,
            'status' => $ticket->status->value,
            'version' => $ticket->version,
            'requester' => ['name' => $ticket->requester->name, 'email' => $ticket->requester->email],
            'escalatedAt' => $ticket->escalated_at?->toIso8601ZuluString(),
            'resolvedAt' => $ticket->resolved_at?->toIso8601ZuluString(),
            'createdAt' => $ticket->created_at?->toIso8601ZuluString(),
            // Only when one ticket is read. The controller leaves out what the reader may not see.
            ...($ticket->relationLoaded('messages') ? ['messages' => $ticket->messages->map(fn (SupportMessage $message): array => (new SupportMessageResource($message, $ticket))->resolve($request))->all()] : []),
        ];
    }
}
