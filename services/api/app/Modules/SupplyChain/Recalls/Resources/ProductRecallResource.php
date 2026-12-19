<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Recalls\Resources;

use App\Modules\SupplyChain\Recalls\Models\ProductRecall;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A product recall as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin ProductRecall
 */
final class ProductRecallResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ProductRecall $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'batchId' => $record->batch_id,
            'reference' => $record->reference,
            'reason' => $record->reason,
            'severity' => $record->severity,
            'initiatedBy' => $record->initiated_by,
            'initiatedAt' => $record->initiated_at?->toIso8601ZuluString(),
            'closedAt' => $record->closed_at?->toIso8601ZuluString(),
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
