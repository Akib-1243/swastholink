<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\DischargeManagement\Resources;

use App\Modules\HealthcareOperations\DischargeManagement\Models\DischargeSummary;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin DischargeSummary
 */
final class DischargeSummaryResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var DischargeSummary $summary */
        $summary = $this->resource;

        return [
            'id' => $summary->id,
            'version' => $summary->version,
            'recordId' => $summary->record_id,
            'stayId' => $summary->stay_id,
            'summary' => $summary->summary,
            'followUpText' => $summary->follow_up_text,
            'approvedBy' => $summary->approved_by,
            'approvedAt' => $summary->approved_at?->toIso8601ZuluString(),
            'status' => $summary->status->value,
            'createdAt' => $summary->created_at?->toIso8601ZuluString(),
        ];
    }
}
