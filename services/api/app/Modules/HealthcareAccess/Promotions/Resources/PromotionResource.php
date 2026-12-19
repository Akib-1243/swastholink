<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Promotions\Resources;

use App\Modules\HealthcareAccess\Promotions\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A promotion as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin Promotion
 */
final class PromotionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Promotion $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'workspaceId' => $record->workspace_id,
            'code' => $record->code,
            'title' => $record->title,
            'discountKind' => $record->discount_kind,
            'percentOff' => $record->percent_off,
            'amountMinor' => $record->amount_minor,
            'currency' => $record->currency,
            'startsAt' => $record->starts_at?->toIso8601ZuluString(),
            'endsAt' => $record->ends_at?->toIso8601ZuluString(),
            'usageLimit' => $record->usage_limit,
            'usedCount' => $record->used_count,
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
