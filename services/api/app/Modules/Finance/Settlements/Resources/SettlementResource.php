<?php

declare(strict_types=1);

namespace App\Modules\Finance\Settlements\Resources;

use App\Modules\Finance\Settlements\Models\Settlement;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A settlement as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin Settlement
 */
final class SettlementResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Settlement $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'workspaceId' => $record->workspace_id,
            'gateway' => $record->gateway,
            'gatewayRef' => $record->gateway_ref,
            'grossMinor' => $record->gross_minor,
            'feeMinor' => $record->fee_minor,
            'netMinor' => $record->net_minor,
            'currency' => $record->currency,
            'periodStart' => $record->period_start?->toDateString(),
            'periodEnd' => $record->period_end?->toDateString(),
            'settledAt' => $record->settled_at?->toIso8601ZuluString(),
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
