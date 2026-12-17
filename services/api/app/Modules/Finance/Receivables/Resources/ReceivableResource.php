<?php

declare(strict_types=1);

namespace App\Modules\Finance\Receivables\Resources;

use App\Modules\Finance\Invoicing\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A receivable is derived from the invoice, so the amounts owed are computed
 * rather than read from a stored column.
 *
 * @mixin Invoice
 */
final class ReceivableResource extends JsonResource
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
            'invoiceId' => $invoice->id,
            'invoiceNumber' => $invoice->invoice_number,
            'currency' => $invoice->currency,
            'totalMinor' => $invoice->total_minor,
            'amountPaidMinor' => $invoice->amount_paid_minor,
            'amountDueMinor' => $invoice->receivableAmountDueMinor(),
            'status' => $invoice->receivableStatus(),
            'issuedAt' => $invoice->issued_at?->toIso8601ZuluString(),
            'dueAt' => $invoice->due_at?->toIso8601ZuluString(),
        ];
    }
}
