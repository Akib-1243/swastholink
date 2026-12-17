<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Support\Resources;

use App\Modules\SharedServices\Support\Models\SupportMessage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin SupportMessage
 */
final class SupportMessageResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var SupportMessage $message */
        $message = $this->resource;

        return [
            'id' => $message->id,
            'version' => $message->version,
            'ticketId' => $message->support_ticket_id,
            'authorUserId' => $message->author_user_id,
            'body' => $message->body,
            'sentAt' => $message->sent_at?->toIso8601ZuluString(),
        ];
    }
}
