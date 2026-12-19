<?php

declare(strict_types=1);

namespace Tests\Feature\Finance;

use App\Modules\Finance\Billing\Models\BillingAccount;
use App\Modules\Finance\Invoicing\Models\Invoice;
use App\Modules\Finance\Payments\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Testing\TestResponse;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

/**
 * The signed payment callback: a valid event applies once, a repeat changes
 * nothing, and anything that does not add up is refused before it is stored.
 */
final class PaymentWebhookReplayTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    private const string SECRET = 'synthetic-webhook-secret';

    private string $paymentId;

    private string $invoiceId;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCareScenario();
        config([
            'services.payments.webhook_secret' => self::SECRET,
            'services.payments.webhook_tolerance_seconds' => 300,
        ]);

        $account = BillingAccount::query()->create([
            'patient_id' => $this->patient,
            'workspace_id' => null,
            'currency' => 'BDT',
            'balance_minor' => 0,
        ]);
        $invoice = Invoice::query()->create([
            'billing_account_id' => $account->id,
            'invoice_number' => 'INV-001',
            'currency' => 'BDT',
            'total_minor' => 500000,
            'status' => 'issued',
            'issued_at' => now(),
        ]);
        $payment = Payment::query()->create([
            'invoice_id' => $invoice->id,
            'patient_id' => $this->patient,
            'amount_minor' => 500000,
            'currency' => 'BDT',
            'status' => 'pending',
            'gateway' => 'synthetic_gateway',
            'gateway_ref' => 'PAY-REF-1',
        ]);
        $this->invoiceId = $invoice->id;
        $this->paymentId = $payment->id;
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function event(array $overrides = []): array
    {
        return array_merge([
            'gateway' => 'synthetic_gateway',
            'eventRef' => 'evt-1',
            'eventType' => 'payment.succeeded',
            'paymentReference' => 'PAY-REF-1',
            'occurredAt' => now()->toIso8601ZuluString(),
            'amountMinor' => 500000,
            'currency' => 'BDT',
        ], $overrides);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function send(array $payload, ?string $signature = null): TestResponse
    {
        $body = json_encode($payload, JSON_THROW_ON_ERROR);
        $signature ??= 'sha256='.hash_hmac('sha256', $body, self::SECRET);

        return $this->call('POST', '/api/v1/finance/payments/provider-events', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_ACCEPT' => 'application/json',
            'HTTP_X_SIGNATURE' => $signature,
        ], $body);
    }

    private function paymentStatus(): string
    {
        return (string) DB::table('payments')->where('id', $this->paymentId)->value('status');
    }

    private function invoicePaidMinor(): int
    {
        return (int) DB::table('invoices')->where('id', $this->invoiceId)->value('amount_paid_minor');
    }

    public function test_a_signed_callback_applies_once_and_a_replay_changes_nothing(): void
    {
        $this->send($this->event())
            ->assertCreated()
            ->assertJsonPath('outcome', 'applied');
        $this->assertSame('succeeded', $this->paymentStatus());
        $this->assertSame('paid', DB::table('invoices')->where('id', $this->invoiceId)->value('status'));
        $this->assertSame(500000, $this->invoicePaidMinor());

        $this->send($this->event())
            ->assertCreated()
            ->assertJsonPath('outcome', 'duplicate');
        $this->assertSame(500000, $this->invoicePaidMinor());
        $this->assertSame(2, DB::table('payment_provider_events')->count());
    }

    public function test_a_wrong_signature_is_refused_and_nothing_is_stored(): void
    {
        $this->send($this->event(), 'sha256='.str_repeat('0', 64))->assertStatus(401);

        $this->assertSame('pending', $this->paymentStatus());
        $this->assertSame(0, DB::table('payment_provider_events')->count());
    }

    public function test_a_callback_whose_amount_disagrees_with_the_payment_is_rejected(): void
    {
        $this->send($this->event(['eventRef' => 'evt-amount', 'amountMinor' => 100]))
            ->assertCreated()
            ->assertJsonPath('outcome', 'rejected');

        $this->assertSame('pending', $this->paymentStatus());
        $this->assertSame(0, $this->invoicePaidMinor());
    }

    public function test_a_callback_in_another_currency_is_rejected(): void
    {
        $this->send($this->event(['eventRef' => 'evt-currency', 'currency' => 'USD']))
            ->assertCreated()
            ->assertJsonPath('outcome', 'rejected');

        $this->assertSame('pending', $this->paymentStatus());
    }

    public function test_a_stale_callback_is_refused(): void
    {
        $this->send($this->event(['occurredAt' => now()->subHour()->toIso8601ZuluString()]))
            ->assertStatus(422);

        $this->assertSame('pending', $this->paymentStatus());
        $this->assertSame(0, DB::table('payment_provider_events')->count());
    }

    public function test_callbacks_are_refused_when_no_secret_is_configured(): void
    {
        config(['services.payments.webhook_secret' => null]);

        $this->send($this->event())->assertStatus(503);
        $this->assertSame('pending', $this->paymentStatus());
    }
}
