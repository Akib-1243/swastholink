<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataRetention\Resources;

use App\Modules\Privacy\DataRetention\Models\RetentionRule;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin RetentionRule
 */
final class DataRetentionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var RetentionRule $rule */
        $rule = $this->resource;

        return [
            'id' => $rule->id,
            'version' => $rule->version,
            'scope' => $rule->scope,
            'retentionDays' => $rule->retention_days,
            'onHold' => $rule->onHold(),
            'legalHolds' => $rule->legalHolds->map(fn ($hold): array => [
                'id' => $hold->id,
                'reason' => $hold->reason,
                'placedAt' => $hold->placed_at?->toIso8601ZuluString(),
                'releasedAt' => $hold->released_at?->toIso8601ZuluString(),
            ])->values()->all(),
            'reviewedAt' => $rule->reviewed_at?->toIso8601ZuluString(),
        ];
    }
}
