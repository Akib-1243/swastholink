<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Requisitions\Resources;

use App\Modules\SupplyChain\Requisitions\Models\Requisition;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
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
            'workspaceId' => $record->workspace_id,
            'status' => $record->status->value,
            'version' => $record->version,
            'approvedBy' => $record->approved_by,
            'approvedAt' => $record->approved_at?->toIso8601ZuluString(),
            'requestedBy' => $record->requested_by,
        ];
    }
}
