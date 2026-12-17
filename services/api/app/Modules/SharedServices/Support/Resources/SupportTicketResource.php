<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Support\Resources;

use App\Modules\SharedServices\Support\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin SupportTicket
 */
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
            'version' => $ticket->version,
            'requesterId' => $ticket->requester_id,
            'workspaceId' => $ticket->workspace_id,
            'category' => $ticket->category,
            'subject' => $ticket->subject,
            'body' => $ticket->body,
            'status' => $ticket->status,
            'priority' => $ticket->priority,
            'resolvedAt' => $ticket->resolved_at?->toIso8601ZuluString(),
            'createdAt' => $ticket->created_at?->toIso8601ZuluString(),
        ];
    }
}
