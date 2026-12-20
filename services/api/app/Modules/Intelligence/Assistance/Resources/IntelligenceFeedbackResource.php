<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Resources;

use App\Modules\Intelligence\Assistance\Models\IntelligenceFeedback;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin IntelligenceFeedback
 */
final class IntelligenceFeedbackResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var IntelligenceFeedback $feedback */
        $feedback = $this->resource;

        return [
            'id' => $feedback->id,
            'outputId' => $feedback->output_id,
            'userId' => $feedback->user_id,
            'helpful' => $feedback->helpful,
            'reasonCode' => $feedback->reason_code,
            'comment' => $feedback->comment,
            'version' => $feedback->version,
            'createdAt' => $feedback->created_at?->toIso8601ZuluString(),
            'updatedAt' => $feedback->updated_at?->toIso8601ZuluString(),
        ];
    }
}
