<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ActiveResponses\Resources;

use App\Modules\MedicalResponse\ActiveResponses\Models\ActiveResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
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
            'workspaceId' => $record->workspace_id,
            'status' => $record->status->value,
            'version' => $record->version,
            'onSceneAt' => $record->on_scene_at?->toIso8601ZuluString(),
            'endedAt' => $record->ended_at?->toIso8601ZuluString(),
        ];
    }
}
