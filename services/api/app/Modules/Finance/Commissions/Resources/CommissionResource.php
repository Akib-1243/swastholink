<?php

declare(strict_types=1);

namespace App\Modules\Finance\Commissions\Resources;

use App\Modules\Finance\Commissions\Models\Commission;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A commission as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin Commission
 */
final class CommissionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Commission $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'paymentId' => $record->payment_id,
            'beneficiaryId' => $record->beneficiary_id,
            'ratePercent' => $record->rate_percent,
            'amountMinor' => $record->amount_minor,
            'currency' => $record->currency,
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
