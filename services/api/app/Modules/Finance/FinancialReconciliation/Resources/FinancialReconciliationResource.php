<?php

declare(strict_types=1);

namespace App\Modules\Finance\FinancialReconciliation\Resources;

use App\Modules\Finance\FinancialReconciliation\Models\FinancialReconciliation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A financial reconciliation as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin FinancialReconciliation
 */
final class FinancialReconciliationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var FinancialReconciliation $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'workspaceId' => $record->workspace_id,
            'settlementId' => $record->settlement_id,
            'periodStart' => $record->period_start?->toDateString(),
            'periodEnd' => $record->period_end?->toDateString(),
            'expectedMinor' => $record->expected_minor,
            'actualMinor' => $record->actual_minor,
            'currency' => $record->currency,
            'preparedBy' => $record->prepared_by,
            'reviewedBy' => $record->reviewed_by,
            'reviewedAt' => $record->reviewed_at?->toIso8601ZuluString(),
            'notes' => $record->notes,
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
