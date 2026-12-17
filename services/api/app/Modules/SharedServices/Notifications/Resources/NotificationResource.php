<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Notifications\Resources;

use App\Modules\SharedServices\Notifications\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Notification
 */
final class NotificationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Notification $notification */
        $notification = $this->resource;

        return [
            'id' => $notification->id,
            'category' => $notification->category,
            'title' => $notification->title,
            'body' => $notification->body,
            'actionUrl' => $notification->action_url,
            'readAt' => $notification->read_at?->toIso8601ZuluString(),
            'createdAt' => $notification->created_at?->toIso8601ZuluString(),
        ];
    }
}
