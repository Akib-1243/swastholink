<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Requisitions\Resources;

use App\Modules\SupplyChain\Requisitions\Models\Requisition;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A requisition as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin Requisition
 */
final class RequisitionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Requisition $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'caseId' => $record->case_id,
            'workspaceId' => $record->workspace_id,
            'warehouseId' => $record->warehouse_id,
            'requisitionNumber' => $record->requisition_number,
            'requestedBy' => $record->requested_by,
            'neededOn' => $record->needed_on?->toDateString(),
            'approvedBy' => $record->approved_by,
            'approvedAt' => $record->approved_at?->toIso8601ZuluString(),
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
