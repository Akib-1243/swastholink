<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Reviews\Resources;

use App\Modules\HealthcareAccess\Reviews\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Review
 */
final class ReviewResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Review $review */
        $review = $this->resource;

        return [
            'id' => $review->id,
            'version' => $review->version,
            'appointmentId' => $review->appointment_id,
            'bookingId' => $review->booking_id,
            'rating' => $review->rating,
            'body' => $review->body,
            'moderationStatus' => $review->moderation_status,
            'providerReply' => $review->provider_reply,
            'createdAt' => $review->created_at?->toIso8601ZuluString(),
        ];
    }
}
