<?php

declare(strict_types=1);

namespace App\Modules\Finance\FinancialReconciliation\Resources;

use App\Modules\Finance\FinancialReconciliation\Models\FinancialReconciliation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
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
            'status' => $record->status->value,
            'version' => $record->version,
            'reviewedBy' => $record->reviewed_by,
            'reviewedAt' => $record->reviewed_at?->toIso8601ZuluString(),
            'preparedBy' => $record->prepared_by,
        ];
    }
}
