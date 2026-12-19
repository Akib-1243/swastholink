<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\Reconciliation\Resources;

use App\Modules\Interoperability\Reconciliation\Models\ExchangeReconciliation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A exchange reconciliation as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin ExchangeReconciliation
 */
final class ExchangeReconciliationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ExchangeReconciliation $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'exchangeId' => $record->exchange_id,
            'differenceCode' => $record->difference_code,
            'reviewerId' => $record->reviewer_id,
            'resolutionCode' => $record->resolution_code,
            'resolvedAt' => $record->resolved_at?->toIso8601ZuluString(),
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
