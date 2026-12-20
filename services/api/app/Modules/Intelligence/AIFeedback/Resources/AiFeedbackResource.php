<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AIFeedback\Resources;

use App\Modules\Intelligence\AIFeedback\Models\AiFeedback;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin AiFeedback
 */
final class AiFeedbackResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var AiFeedback $feedback */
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
