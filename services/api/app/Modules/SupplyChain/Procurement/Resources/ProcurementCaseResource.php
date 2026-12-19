<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Procurement\Resources;

use App\Modules\SupplyChain\Procurement\Models\ProcurementCase;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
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
            'status' => $record->status->value,
            'version' => $record->version,
        ];
    }
}
