<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ActiveResponses\Resources;

use App\Modules\MedicalResponse\ActiveResponses\Models\ActiveResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A active response as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin ActiveResponse
 */
final class ActiveResponseResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ActiveResponse $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'requestId' => $record->request_id,
            'workspaceId' => $record->workspace_id,
            'acceptedBy' => $record->accepted_by,
            'acceptedAt' => $record->accepted_at?->toIso8601ZuluString(),
            'onSceneAt' => $record->on_scene_at?->toIso8601ZuluString(),
            'endedAt' => $record->ended_at?->toIso8601ZuluString(),
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
