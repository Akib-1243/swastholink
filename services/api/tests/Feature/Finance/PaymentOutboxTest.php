<?php

declare(strict_types=1);

namespace Tests\Feature\Finance;

use App\Modules\Finance\Billing\Models\BillingAccount;
use App\Modules\Finance\Invoicing\Models\Invoice;
use App\Modules\Finance\Payments\Models\Payment;
use App\Modules\SharedServices\Notifications\Models\OutboxEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\Feature\Support\AssertsOutboxPayload;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

/** Outbox producers for payments (Slice 10): a payment that succeeds or fails, by webhook or by the patient's own intent, writes one event. */
final class PaymentOutboxTest extends TestCase
{
    use AssertsOutboxPayload, CareScenario, RefreshDatabase;

    private const string SECRET = 'synthetic-webhook-secret';

    private string $invoiceId;

    private string $paymentId;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCareScenario();
        config([
            'services.payments.webhook_secret' => self::SECRET,
            'services.payments.webhook_tolerance_seconds' => 300,
        ]);

        $account = BillingAccount::query()->create([
            'patient_id' => $this->patient, 'workspace_id' => null, 'currency' => 'BDT', 'balance_minor' => 0,
        ]);
        $invoice = Invoice::query()->create([
            'billing_account_id' => $account->id, 'invoice_number' => 'INV-001', 'currency' => 'BDT',
            'total_minor' => 500000, 'status' => 'issued', 'issued_at' => now(),
        ]);
        $payment = Payment::query()->create([
            'invoice_id' => $invoice->id, 'patient_id' => $this->patient, 'amount_minor' => 500000,
            'currency' => 'BDT', 'status' => 'pending', 'gateway' => 'synthetic_gateway', 'gateway_ref' => 'PAY-REF-1',
        ]);
        $this->invoiceId = $invoice->id;
        $this->paymentId = $payment->id;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function send(array $payload): TestResponse
    {
        $body = json_encode($payload, JSON_THROW_ON_ERROR);

        return $this->call('POST', '/api/v1/finance/payments/provider-events', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_ACCEPT' => 'application/json',
            'HTTP_X_SIGNATURE' => 'sha256='.hash_hmac('sha256', $body, self::SECRET),
        ], $body);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function event(array $overrides = []): array
    {
        return array_merge([
            'gateway' => 'synthetic_gateway', 'eventRef' => 'evt-1', 'eventType' => 'payment.succeeded',
            'paymentReference' => 'PAY-REF-1', 'occurredAt' => now()->toIso8601ZuluString(),
            'amountMinor' => 500000, 'currency' => 'BDT',
        ], $overrides);
    }

    public function test_a_succeeded_webhook_writes_one_event_and_a_replay_writes_none(): void
    {
        $this->send($this->event())->assertCreated()->assertJsonPath('outcome', 'applied');
        $this->send($this->event())->assertCreated()->assertJsonPath('outcome', 'duplicate');

        $events = OutboxEvent::query()->where('event_type', 'payment.succeeded')->get();
        $this->assertCount(1, $events);
        $event = $events->first();
        $this->assertSame('payment', $event->subject_type);
        $this->assertSame($this->paymentId, $event->subject_id);
        $this->assertSamePayload(['paymentId' => $this->paymentId, 'invoiceId' => $this->invoiceId, 'amountMinor' => 500000, 'currency' => 'BDT'], $event->payload);
        $this->assertNull($event->processed_at);
    }

    public function test_a_failed_webhook_writes_payment_failed_with_the_same_subject(): void
    {
        $this->send($this->event(['eventRef' => 'evt-2', 'eventType' => 'payment.failed']))
            ->assertCreated()->assertJsonPath('outcome', 'applied');

        $events = OutboxEvent::query()->where('event_type', 'payment.failed')->get();
        $this->assertCount(1, $events);
        $this->assertSame($this->paymentId, $events->first()->subject_id);
        $this->assertSamePayload(['paymentId' => $this->paymentId, 'invoiceId' => $this->invoiceId, 'amountMinor' => 500000, 'currency' => 'BDT'], $events->first()->payload);
        $this->assertSame(0, OutboxEvent::query()->where('event_type', 'payment.succeeded')->count());
    }

    public function test_a_rejected_or_wrong_currency_webhook_writes_no_event(): void
    {
        $this->send($this->event(['eventRef' => 'evt-3', 'amountMinor' => 100]))->assertCreated()->assertJsonPath('outcome', 'rejected');
        $this->send($this->event(['eventRef' => 'evt-4', 'currency' => 'USD']))->assertCreated()->assertJsonPath('outcome', 'rejected');

        $this->assertSame(0, OutboxEvent::query()->where('event_type', 'payment.succeeded')->count());
    }

    public function test_the_patients_own_payment_writes_one_event_and_an_idempotent_retry_writes_none(): void
    {
        $body = ['invoiceId' => $this->invoiceId, 'amountMinor' => 100000, 'idempotencyKey' => 'pay-intent-1'];

        $first = $this->as($this->patientUser)->postJson('/api/v1/finance/payments/intents', $body)->assertCreated()->json('id');
        $this->as($this->patientUser)->postJson('/api/v1/finance/payments/intents', $body)->assertCreated()->json('id');

        $events = OutboxEvent::query()->where('event_type', 'payment.succeeded')->get();
        $this->assertCount(1, $events);
        $this->assertSame($first, $events->first()->subject_id);
        $this->assertSamePayload(['paymentId' => $first, 'invoiceId' => $this->invoiceId, 'amountMinor' => 100000, 'currency' => 'BDT'], $events->first()->payload);
    }
}
