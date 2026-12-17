<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Messaging\Resources;

use App\Modules\SharedServices\Messaging\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Message
 */
final class MessageResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Message $message */
        $message = $this->resource;

        return [
            'id' => $message->id,
            'version' => $message->version,
            'threadId' => $message->message_thread_id,
            'senderUserId' => $message->sender_user_id,
            'body' => $message->body,
            'sentAt' => $message->sent_at?->toIso8601ZuluString(),
            'attachments' => $message->attachments->map(fn ($attachment): array => [
                'id' => $attachment->id,
                'fileName' => $attachment->file_name,
                'mediaType' => $attachment->media_type,
                'sizeBytes' => $attachment->size_bytes,
            ])->values()->all(),
        ];
    }
}
