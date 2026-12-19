<?php

declare(strict_types=1);

namespace App\Modules\Governance\Assurance\Resources;

use App\Modules\Governance\Assurance\Models\AssuranceReview;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A assurance review as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin AssuranceReview
 */
final class AssuranceReviewResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var AssuranceReview $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'workspaceId' => $record->workspace_id,
            'reviewerId' => $record->reviewer_id,
            'subjectType' => $record->subject_type,
            'subjectId' => $record->subject_id,
            'outcome' => $record->outcome,
            'comment' => $record->comment,
            'reviewedAt' => $record->reviewed_at?->toIso8601ZuluString(),
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
