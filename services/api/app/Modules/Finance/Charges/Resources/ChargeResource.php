<?php

declare(strict_types=1);

namespace App\Modules\Finance\Charges\Resources;

use App\Modules\Finance\Charges\Models\Charge;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A charge as the API returns it. Hashes and secrets are never returned.
 *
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
            'patientId' => $record->patient_id,
            'workspaceId' => $record->workspace_id,
            'billingAccountId' => $record->billing_account_id,
            'encounterId' => $record->encounter_id,
            'stayId' => $record->stay_id,
            'orderItemId' => $record->order_item_id,
            'diagnosticOrderItemId' => $record->diagnostic_order_item_id,
            'dispenseId' => $record->dispense_id,
            'description' => $record->description,
            'quantity' => $record->quantity,
            'unitMinor' => $record->unit_minor,
            'amountMinor' => $record->amount_minor,
            'currency' => $record->currency,
            'chargedAt' => $record->charged_at?->toIso8601ZuluString(),
            'createdBy' => $record->created_by,
            'status' => $record->status->value,
            'voidReasonCode' => $record->void_reason_code,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
