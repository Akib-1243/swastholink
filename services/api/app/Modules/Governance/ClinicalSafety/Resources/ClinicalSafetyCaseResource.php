<?php

declare(strict_types=1);

namespace App\Modules\Governance\ClinicalSafety\Resources;

use App\Modules\Governance\ClinicalSafety\Models\ClinicalSafetyCase;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class ClinicalSafetyCaseResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ClinicalSafetyCase $case */
        $case = $this->resource;

        return [
            'id' => $case->id,
            'workspaceId' => $case->workspace_id,
            'recordId' => $case->record_id,
            'title' => $case->title,
            'hazard' => $case->hazard,
            'mitigation' => $case->mitigation,
            'status' => $case->status->value,
            'version' => $case->version,
            'writtenByMe' => $case->written_by === $request->user()?->getAuthIdentifier(),
            'approvedAt' => $case->approved_at?->toIso8601ZuluString(),
            'createdAt' => $case->created_at?->toIso8601ZuluString(),
        ];
    }
}
