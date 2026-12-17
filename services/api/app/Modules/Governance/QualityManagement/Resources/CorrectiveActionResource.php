<?php

declare(strict_types=1);

namespace App\Modules\Governance\QualityManagement\Resources;

use App\Modules\Governance\QualityManagement\Models\CorrectiveAction;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin CorrectiveAction
 */
final class CorrectiveActionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var CorrectiveAction $action */
        $action = $this->resource;

        return [
            'id' => $action->id,
            'version' => $action->version,
            'qualityEventId' => $action->quality_event_id,
            'incidentId' => $action->incident_id,
            'riskId' => $action->risk_id,
            'title' => $action->title,
            'ownerId' => $action->owner_id,
            'dueOn' => $action->due_on?->toIso8601ZuluString(),
            'completedAt' => $action->completed_at?->toIso8601ZuluString(),
            'verifiedBy' => $action->verified_by,
            'status' => $action->status->value,
            'createdAt' => $action->created_at?->toIso8601ZuluString(),
        ];
    }
}
