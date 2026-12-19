<?php

declare(strict_types=1);

namespace App\Modules\Finance\Payables\Resources;

use App\Modules\Finance\Payables\Models\Payable;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A payable as the API returns it. Hashes and secrets are never returned.
 *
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
            'counterpartyId' => $record->counterparty_id,
            'purchaseOrderId' => $record->purchase_order_id,
            'billReference' => $record->bill_reference,
            'amountMinor' => $record->amount_minor,
            'paidMinor' => $record->paid_minor,
            'currency' => $record->currency,
            'dueAt' => $record->due_at?->toIso8601ZuluString(),
            'approvedBy' => $record->approved_by,
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
