<?php

declare(strict_types=1);

namespace App\Modules\Finance\Payables\Resources;

use App\Modules\Finance\Payables\Models\Payable;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Payable
 */
final class PayableResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Payable $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'workspaceId' => $record->workspace_id,
            'status' => $record->status->value,
            'version' => $record->version,
            'approvedBy' => $record->approved_by,
            'paidMinor' => $record->paid_minor,
        ];
    }
}
