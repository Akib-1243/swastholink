<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Messaging\Resources;

use App\Modules\SharedServices\Messaging\Models\MessageThread;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin MessageThread
 */
final class MessageThreadResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var MessageThread $thread */
        $thread = $this->resource;

        return [
            'id' => $thread->id,
            'version' => $thread->version,
            'patientId' => $thread->patient_id,
            'workspaceId' => $thread->workspace_id,
            'subject' => $thread->subject,
            'status' => $thread->status,
            'lastMessageAt' => $thread->last_message_at?->toIso8601ZuluString(),
            'createdAt' => $thread->created_at?->toIso8601ZuluString(),
        ];
    }
}
