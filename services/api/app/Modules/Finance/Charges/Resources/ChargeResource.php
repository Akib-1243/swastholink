<?php

declare(strict_types=1);

namespace App\Modules\Finance\Charges\Resources;

use App\Modules\Finance\Charges\Models\Charge;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Charge
 */
final class ChargeResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Charge $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'workspaceId' => $record->workspace_id,
            'status' => $record->status->value,
            'version' => $record->version,
            'voidReasonCode' => $record->void_reason_code,
        ];
    }
}
