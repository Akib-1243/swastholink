<?php

declare(strict_types=1);

namespace App\Modules\Finance\Reimbursements\Resources;

use App\Modules\Finance\Reimbursements\Models\Reimbursement;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A reimbursement as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin Reimbursement
 */
final class ReimbursementResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Reimbursement $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'claimId' => $record->claim_id,
            'paymentId' => $record->payment_id,
            'currency' => $record->currency,
            'amountMinor' => $record->amount_minor,
            'status' => $record->status->value,
            'receivedAt' => $record->received_at?->toIso8601ZuluString(),
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
