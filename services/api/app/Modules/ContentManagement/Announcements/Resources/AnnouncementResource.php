<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Announcements\Resources;

use App\Modules\ContentManagement\Announcements\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A announcement as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin Announcement
 */
final class AnnouncementResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Announcement $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'workspaceId' => $record->workspace_id,
            'audience' => $record->audience,
            'title' => $record->title,
            'body' => $record->body,
            'createdBy' => $record->created_by,
            'startsAt' => $record->starts_at?->toIso8601ZuluString(),
            'endsAt' => $record->ends_at?->toIso8601ZuluString(),
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
