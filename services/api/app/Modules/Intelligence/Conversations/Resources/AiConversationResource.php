<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Conversations\Resources;

use App\Modules\Intelligence\Conversations\Models\AiConversation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin AiConversation
 */
final class AiConversationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var AiConversation $conversation */
        $conversation = $this->resource;

        return [
            'id' => $conversation->id,
            'version' => $conversation->version,
            'title' => $conversation->title,
            'patientId' => $conversation->patient_id,
            'workspaceId' => $conversation->workspace_id,
            'status' => $conversation->status->value,
            'expiresAt' => $conversation->expires_at?->toIso8601ZuluString(),
            'createdAt' => $conversation->created_at?->toIso8601ZuluString(),
        ];
    }
}
