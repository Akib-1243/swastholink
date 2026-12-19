<?php

declare(strict_types=1);

namespace App\Modules\Finance\Estimates\Resources;

use App\Modules\Finance\Estimates\Models\Estimate;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Estimate
 */
final class EstimateResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Estimate $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'workspaceId' => $record->workspace_id,
            'status' => $record->status->value,
            'version' => $record->version,
        ];
    }
}
