<?php

declare(strict_types=1);

namespace App\Modules\Finance\Invoicing\Resources;

use App\Modules\Finance\Invoicing\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Invoice
 */
final class InvoiceResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Invoice $invoice */
        $invoice = $this->resource;

        return [
            'id' => $invoice->id,
            'version' => $invoice->version,
            'billingAccountId' => $invoice->billing_account_id,
            'invoiceNumber' => $invoice->invoice_number,
            'currency' => $invoice->currency,
            'totalMinor' => $invoice->total_minor,
            'amountPaidMinor' => $invoice->amount_paid_minor,
            'amountDueMinor' => $invoice->amountDueMinor(),
            'status' => $invoice->status,
            'issuedAt' => $invoice->issued_at?->toIso8601ZuluString(),
            'dueAt' => $invoice->due_at?->toIso8601ZuluString(),
            'items' => $invoice->items->map(fn ($item): array => [
                'id' => $item->id,
                'description' => $item->description,
                'quantity' => $item->quantity,
                'unitPriceMinor' => $item->unit_price_minor,
                'taxMinor' => $item->tax_minor,
                'totalMinor' => $item->total_minor,
            ])->values()->all(),
            'createdAt' => $invoice->created_at?->toIso8601ZuluString(),
        ];
    }
}
