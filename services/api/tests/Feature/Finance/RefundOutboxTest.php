<?php

declare(strict_types=1);

namespace Tests\Feature\Finance;

use App\Modules\Finance\Billing\Models\BillingAccount;
use App\Modules\Finance\Invoicing\Models\Invoice;
use App\Modules\Finance\Payments\Models\Payment;
use App\Modules\Finance\Refunds\Enums\RefundStatus;
use App\Modules\Finance\Refunds\Models\Refund;
use App\Modules\SharedServices\Notifications\Models\OutboxEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\AssertsOutboxPayload;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

/** Outbox producer for refunds (Slice 17): completing a refund writes one payment.refunded event. */
final class RefundOutboxTest extends TestCase
{
    use AssertsOutboxPayload, CareScenario, RefreshDatabase;

    private Payment $payment;

    private Refund $refund;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCareScenario();

        $account = BillingAccount::query()->create([
            'patient_id' => $this->patient, 'workspace_id' => $this->workspace, 'currency' => 'BDT', 'balance_minor' => 0,
        ]);
        $invoice = Invoice::query()->create([
            'billing_account_id' => $account->id, 'invoice_number' => 'INV-REFUND-1', 'currency' => 'BDT',
            'total_minor' => 500000, 'status' => 'issued', 'issued_at' => now(),
        ]);
        $this->payment = Payment::query()->create([
            'invoice_id' => $invoice->id, 'patient_id' => $this->patient, 'amount_minor' => 500000,
            'currency' => 'BDT', 'status' => 'succeeded', 'gateway' => 'synthetic_gateway', 'gateway_ref' => 'PAY-REF-1',
        ]);
        $this->refund = Refund::query()->create([
            'payment_id' => $this->payment->id, 'currency' => 'BDT', 'amount_minor' => 200000,
            'reason_code' => 'duplicate_charge', 'requested_by' => $this->member->id,
            'approved_by' => $this->owner->id, 'approved_at' => now(),
            'idempotency_key' => 'refund-key-1', 'status' => RefundStatus::Approved->value,
        ]);
    }

    public function test_completing_an_approved_refund_writes_one_payment_refunded_event(): void
    {
        $this->assertSame(0, OutboxEvent::query()->where('event_type', 'payment.refunded')->count());

        $this->as($this->owner)->postJson("/api/v1/finance/refunds/{$this->refund->id}/complete", ['version' => 1])
            ->assertOk()->assertJsonPath('status', 'succeeded')->assertJsonPath('version', 2);

        $events = OutboxEvent::query()->where('event_type', 'payment.refunded')->get();
        $this->assertCount(1, $events);
        $event = $events->first();
        $this->assertSame('refund', $event->subject_type);
        $this->assertSame($this->refund->id, $event->subject_id);
        $this->assertSamePayload([
            'refundId' => $this->refund->id,
            'paymentId' => $this->payment->id,
            'amountMinor' => 200000,
            'currency' => 'BDT',
        ], $event->payload);
        $this->assertNull($event->processed_at);
        $this->assertSame(0, $event->attempts);
        $this->assertDatabaseHas('audit_events', ['action' => 'refund.complete']);
    }

    public function test_a_refund_in_processing_can_be_completed_too(): void
    {
        $this->refund->forceFill(['status' => RefundStatus::Processing])->save();

        $this->as($this->owner)->postJson("/api/v1/finance/refunds/{$this->refund->id}/complete", ['version' => 1])
            ->assertOk()->assertJsonPath('status', 'succeeded');

        $this->assertSame(1, OutboxEvent::query()->where('event_type', 'payment.refunded')->count());
    }

    public function test_refused_completions_write_no_event(): void
    {
        $path = "/api/v1/finance/refunds/{$this->refund->id}/complete";

        // A stale version is a conflict; the workspace member may read but not change; an outsider cannot see it.
        $this->as($this->owner)->postJson($path, ['version' => 9])->assertConflict();
        $this->as($this->member)->postJson($path, ['version' => 1])->assertForbidden();
        $this->as($this->outsider)->postJson($path, ['version' => 1])->assertNotFound();
        $this->assertSame(0, OutboxEvent::query()->where('event_type', 'payment.refunded')->count());

        // A second completion is refused, and a declined refund can never be completed.
        $this->as($this->owner)->postJson($path, ['version' => 1])->assertOk();
        $this->as($this->owner)->postJson($path, ['version' => 2])->assertConflict();

        $declined = Refund::query()->create([
            'payment_id' => $this->payment->id, 'currency' => 'BDT', 'amount_minor' => 100000,
            'reason_code' => 'duplicate_charge', 'requested_by' => $this->member->id,
            'idempotency_key' => 'refund-key-2', 'status' => RefundStatus::Declined->value,
        ]);
        $this->as($this->owner)->postJson("/api/v1/finance/refunds/{$declined->id}/complete", ['version' => 1])->assertConflict();

        $this->assertSame(1, OutboxEvent::query()->where('event_type', 'payment.refunded')->count());
    }
}
