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
     * @return array<string, string|null>
     */
    public function toArray(Request $request): array
    {
        /** @var Notification $notification */
        $notification = $this->resource;

        return [
            'id' => $notification->id,
            'category' => $notification->category->value,
            'title' => $notification->template_key->title(),
            'body' => $notification->template_key->body(),
            'subjectType' => $notification->subject_type,
            'subjectId' => $notification->subject_id,
            'readAt' => $notification->read_at?->toIso8601ZuluString(),
            'createdAt' => $notification->created_at->toIso8601ZuluString(),
        ];
    }
}
