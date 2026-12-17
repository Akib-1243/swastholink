<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Support\Resources;

use App\Modules\SharedServices\Support\Models\SupportMessage;
use App\Modules\SharedServices\Support\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** The name of the staff member is not shown. */
final class SupportMessageResource extends JsonResource
{
    public function __construct(SupportMessage $message, private SupportTicket $ticket)
    {
        parent::__construct($message);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var SupportMessage $message */
        $message = $this->resource;

        return [
            'id' => $message->id,
            'body' => $message->body,
            'fromStaff' => $message->author_id !== $this->ticket->requester_id,
            'internal' => $message->internal,
            'sentAt' => $message->sent_at->toIso8601ZuluString(),
        ];
    }
}
