<?php

declare(strict_types=1);

namespace App\Modules\Finance\Payments\Services;

use App\Modules\Finance\Invoicing\Models\Invoice;
use App\Modules\Finance\Payments\Models\Payment;
use App\Modules\Finance\Payments\Models\PaymentProviderEvent;
use App\Modules\SharedServices\Notifications\Services\OutboxService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Records what a payment gateway reports about a payment and applies it once.
 *
 * Every event is kept with the hash of its body. An event the gateway sends
 * twice is recorded as a duplicate and changes nothing. Only a pending payment
 * moves: it succeeds (and counts against its invoice) or fails. Anything else
 * is kept as ignored, so the history shows what arrived. Call inside a transaction.
 */
final class PaymentProviderEvents
{
    public function __construct(private OutboxService $outbox) {}

    public const array SUCCEEDED = ['payment.succeeded'];

    public const array FAILED = ['payment.failed'];

    /**
     * @param  array{gateway: string, eventRef: string, eventType: string, paymentReference: string, occurredAt: string, amountMinor?: int, currency?: string}  $event
     * @param  array<string, mixed>  $payload  the body as sent, kept for the record
     */
    public function receive(array $event, array $payload, string $digest): PaymentProviderEvent
    {
        $seen = PaymentProviderEvent::query()->where('gateway', $event['gateway'])->where('event_ref', $event['eventRef'])->lockForUpdate()->first();
        $payment = Payment::query()->where('gateway', $event['gateway'])
            ->where(fn ($q) => $q->where('gateway_ref', $event['paymentReference'])->orWhere('provider_reference', $event['paymentReference']))
            ->lockForUpdate()->first();

        $outcome = match (true) {
            $seen !== null => 'duplicate',
            $payment === null => 'rejected',
            ! $this->matchesPayment($payment, $event) => 'rejected',
            $payment->status !== 'pending' => 'ignored',
            in_array($event['eventType'], self::SUCCEEDED, true) => $this->succeed($payment, $event['eventType']),
            in_array($event['eventType'], self::FAILED, true) => $this->fail($payment),
            default => 'ignored',
        };

        return PaymentProviderEvent::query()->create([
            'payment_id' => $payment?->id,
            'event_type' => $event['eventType'],
            'payload' => $payload,
            'occurred_at' => Carbon::parse($event['occurredAt'])->utc(),
            'gateway' => $event['gateway'],
            // A repeat keeps its own row, so the unique gateway reference stays on the first one.
            'event_ref' => $outcome === 'duplicate' ? null : $event['eventRef'],
            'signature_valid' => true,
            'payload_digest' => $digest,
            'processed_outcome' => $outcome,
        ]);
    }

    /**
     * A signed callback still has to describe the payment it claims to move.
     * When the gateway reports an amount or a currency, it must equal the payment's own.
     *
     * @param  array{amountMinor?: int, currency?: string}  $event
     */
    private function matchesPayment(Payment $payment, array $event): bool
    {
        if (array_key_exists('amountMinor', $event) && (int) $event['amountMinor'] !== $payment->amount_minor) {
            return false;
        }

        return ! array_key_exists('currency', $event)
            || strcasecmp((string) $event['currency'], (string) $payment->currency) === 0;
    }

    private function succeed(Payment $payment, string $eventType): string
    {
        $invoice = Invoice::query()->whereKey($payment->invoice_id)->lockForUpdate()->firstOrFail();
        if ($payment->amount_minor > $invoice->amountDueMinor()) {
            // The invoice was settled another way meanwhile; a person must refund the difference.
            return 'ignored';
        }
        $payment->forceFill(['status' => 'succeeded', 'paid_at' => now(), 'version' => $payment->version + 1])->save();
        $this->outbox->record('payment.succeeded', 'payment', (string) $payment->id, [
            'paymentId' => (string) $payment->id, 'invoiceId' => (string) $invoice->id,
            'amountMinor' => (int) $payment->amount_minor, 'currency' => (string) $payment->currency,
        ], workspaceId: $this->workspaceOf((string) $invoice->id));
        $paid = $invoice->amount_paid_minor + $payment->amount_minor;
        $invoice->forceFill([
            'amount_paid_minor' => $paid,
            'status' => $paid >= $invoice->total_minor ? 'paid' : 'part_paid',
            'version' => $invoice->version + 1,
        ])->save();

        return 'applied';
    }

    private function fail(Payment $payment): string
    {
        $payment->forceFill(['status' => 'failed', 'version' => $payment->version + 1])->save();
        $this->outbox->record('payment.failed', 'payment', (string) $payment->id, [
            'paymentId' => (string) $payment->id, 'invoiceId' => (string) $payment->invoice_id,
            'amountMinor' => (int) $payment->amount_minor, 'currency' => (string) $payment->currency,
        ], workspaceId: $this->workspaceOf((string) $payment->invoice_id));

        return 'applied';
    }

    /** The workspace of the invoice's billing account, when the account belongs to one. */
    private function workspaceOf(string $invoiceId): ?string
    {
        $workspaceId = DB::table('invoices')
            ->join('billing_accounts', 'billing_accounts.id', '=', 'invoices.billing_account_id')
            ->where('invoices.id', $invoiceId)
            ->value('billing_accounts.workspace_id');

        return is_string($workspaceId) ? $workspaceId : null;
    }
}
