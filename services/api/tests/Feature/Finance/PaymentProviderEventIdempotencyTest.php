<?php

declare(strict_types=1);

namespace Tests\Feature\Finance;

use App\Modules\Finance\Billing\Models\BillingAccount;
use App\Modules\Finance\Invoicing\Models\Invoice;
use App\Modules\Finance\Payments\Models\Payment;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

/** Provider-event idempotency at the database level (Slice 21, gap G-12): one row per (gateway, event_ref). */
final class PaymentProviderEventIdempotencyTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    private const string SECRET = 'synthetic-webhook-secret';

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
            'billing_account_id' => $account->id, 'invoice_number' => 'INV-IDEM-1', 'currency' => 'BDT',
            'total_minor' => 500000, 'status' => 'issued', 'issued_at' => now(),
        ]);
        $payment = Payment::query()->create([
            'invoice_id' => $invoice->id, 'patient_id' => $this->patient, 'amount_minor' => 500000,
            'currency' => 'BDT', 'status' => 'pending', 'gateway' => 'synthetic_gateway', 'gateway_ref' => 'PAY-REF-1',
        ]);
        $this->paymentId = $payment->id;
    }

    private function insert(string $gateway, ?string $eventRef, string $outcome = 'applied'): void
    {
        DB::table('payment_provider_events')->insert([
            'id' => (string) Str::uuid(),
            'payment_id' => $this->paymentId,
            'event_type' => 'payment.succeeded',
            'payload' => json_encode(['eventRef' => $eventRef], JSON_THROW_ON_ERROR),
            'occurred_at' => now(),
            'version' => 1,
            'gateway' => $gateway,
            'event_ref' => $eventRef,
            'signature_valid' => true,
            'payload_digest' => str_repeat('a', 64),
            'processed_outcome' => $outcome,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function send(): TestResponse
    {
        $body = json_encode([
            'gateway' => 'synthetic_gateway', 'eventRef' => 'evt-1', 'eventType' => 'payment.succeeded',
            'paymentReference' => 'PAY-REF-1', 'occurredAt' => now()->toIso8601ZuluString(),
            'amountMinor' => 500000, 'currency' => 'BDT',
        ], JSON_THROW_ON_ERROR);

        return $this->call('POST', '/api/v1/finance/payments/provider-events', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_ACCEPT' => 'application/json',
            'HTTP_X_SIGNATURE' => 'sha256='.hash_hmac('sha256', $body, self::SECRET),
        ], $body);
    }

    public function test_the_database_refuses_a_second_event_with_the_same_gateway_reference(): void
    {
        $this->insert('synthetic_gateway', 'evt-1');

        $this->expectException(QueryException::class);
        $this->insert('synthetic_gateway', 'evt-1');
    }

    public function test_the_same_reference_from_another_gateway_is_a_different_event(): void
    {
        $this->insert('gateway_a', 'evt-1');
        $this->insert('gateway_b', 'evt-1');

        $this->assertSame(2, DB::table('payment_provider_events')->count());
    }

    public function test_duplicate_rows_without_a_reference_never_collide(): void
    {
        $this->insert('synthetic_gateway', null, 'duplicate');
        $this->insert('synthetic_gateway', null, 'duplicate');

        $this->assertSame(2, DB::table('payment_provider_events')->whereNull('event_ref')->count());
    }

    public function test_a_replayed_callback_keeps_the_unique_reference_on_the_first_row(): void
    {
        $this->send()->assertCreated()->assertJsonPath('outcome', 'applied');
        $this->send()->assertCreated()->assertJsonPath('outcome', 'duplicate');

        $this->assertSame(2, DB::table('payment_provider_events')->count());
        $this->assertSame(1, DB::table('payment_provider_events')->where('event_ref', 'evt-1')->count());
        $this->assertSame(1, DB::table('payment_provider_events')->whereNull('event_ref')->where('processed_outcome', 'duplicate')->count());
    }
}
