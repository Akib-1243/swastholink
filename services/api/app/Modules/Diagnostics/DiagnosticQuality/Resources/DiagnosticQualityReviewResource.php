<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticQuality\Resources;

use App\Modules\Diagnostics\DiagnosticQuality\Models\DiagnosticQualityReview;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class DiagnosticQualityReviewResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var DiagnosticQualityReview $review */
        $review = $this->resource;

        return [
            'id' => $review->id,
            'reportId' => $review->report_id,
            'patientId' => $review->patientId(),
            'workspaceId' => $review->workspaceId(),
            'outcome' => $review->outcome->value,
            'comment' => $review->comment,
            'reviewerProfessionalId' => $review->reviewer?->professional?->id,
            'reviewedAt' => $review->reviewed_at->toIso8601ZuluString(),
        ];
    }
}
