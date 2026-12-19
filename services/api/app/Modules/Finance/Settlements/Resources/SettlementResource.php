<?php

declare(strict_types=1);

namespace App\Modules\Finance\Settlements\Resources;

use App\Modules\Finance\Settlements\Models\Settlement;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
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
            'status' => $record->status->value,
            'version' => $record->version,
            'settledAt' => $record->settled_at?->toIso8601ZuluString(),
        ];
    }
}
