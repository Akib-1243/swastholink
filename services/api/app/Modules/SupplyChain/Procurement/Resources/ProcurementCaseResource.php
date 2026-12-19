<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Procurement\Resources;

use App\Modules\SupplyChain\Procurement\Models\ProcurementCase;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A procurement case as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin ProcurementCase
 */
final class ProcurementCaseResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ProcurementCase $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'workspaceId' => $record->workspace_id,
            'caseNumber' => $record->case_number,
            'title' => $record->title,
            'requestedBy' => $record->requested_by,
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
