<?php

declare(strict_types=1);

namespace App\Modules\Finance\Refunds\Resources;

use App\Modules\Finance\Refunds\Models\Refund;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A refund as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin Refund
 */
final class RefundResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Refund $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'paymentId' => $record->payment_id,
            'currency' => $record->currency,
            'amountMinor' => $record->amount_minor,
            'reasonCode' => $record->reason_code,
            'requestedBy' => $record->requested_by,
            'approvedBy' => $record->approved_by,
            'approvedAt' => $record->approved_at?->toIso8601ZuluString(),
            'gatewayRef' => $record->gateway_ref,
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
