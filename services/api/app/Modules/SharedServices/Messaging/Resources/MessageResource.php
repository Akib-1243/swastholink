<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Messaging\Resources;

use App\Modules\SharedServices\Messaging\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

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
            'threadId' => $message->thread_id,
            'body' => $message->body_encrypted,
            'sentAt' => $message->sent_at->toIso8601ZuluString(),
            'sentByMe' => $message->sender_id === $request->user()?->getAuthIdentifier(),
            'senderName' => $this->name($message),
        ];
    }

    /** The controller gives every message the conversation with its people. */
    private function name(Message $message): ?string
    {
        $thread = $message->thread;
        $sender = $thread->participants->firstWhere('user_id', $message->sender_id);

        return $thread->patient->user_id === $message->sender_id ? $thread->patient->display_name : $sender?->user->professional?->public_name;
    }
}
