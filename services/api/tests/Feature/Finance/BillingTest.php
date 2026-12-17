<?php

declare(strict_types=1);

namespace Tests\Feature\Finance;

use App\Modules\Finance\Billing\Models\BillingAccount;
use App\Modules\Finance\Invoicing\Models\Invoice;
use App\Modules\Finance\Payments\Models\Payment;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

final class BillingTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCareScenario();
    }

    public function test_a_patient_lists_their_billing_accounts(): void
    {
        $this->addAccount();

        $this->as($this->patientUser)->getJson('/api/v1/finance/billing')
            ->assertOk()
            ->assertJsonPath('data.0.currency', 'BDT')
            ->assertJsonPath('data.0.balanceMinor', 0);
    }

    public function test_a_billing_account_is_created_once_for_the_patient(): void
    {
        $this->as($this->patientUser)->postJson('/api/v1/finance/billing', ['currency' => 'BDT'])
            ->assertCreated();

        $this->as($this->patientUser)->postJson('/api/v1/finance/billing', ['currency' => 'BDT'])
            ->assertCreated();

        $this->as($this->patientUser)->getJson('/api/v1/finance/billing')
            ->assertOk()->assertJsonCount(1, 'data');
    }

    public function test_a_patient_lists_their_invoices(): void
    {
        $account = $this->addAccount();
        $this->addInvoice($account, 500000);

        $this->as($this->patientUser)->getJson('/api/v1/finance/invoicing')
            ->assertOk()
            ->assertJsonPath('data.0.invoiceNumber', 'INV-001')
            ->assertJsonPath('data.0.totalMinor', 500000)
            ->assertJsonPath('data.0.amountDueMinor', 500000);
    }

    public function test_an_invoice_is_read_with_its_items(): void
    {
        $account = $this->addAccount();
        $invoice = $this->addInvoice($account, 300000, [
            ['description' => 'Consultation', 'quantity' => 1, 'unitPriceMinor' => 300000],
        ]);

        $this->as($this->patientUser)->getJson("/api/v1/finance/invoicing/{$invoice->id}")
            ->assertOk()
            ->assertJsonPath('invoiceNumber', 'INV-001')
            ->assertJsonCount(1, 'items')
            ->assertJsonPath('items.0.description', 'Consultation');
    }

    public function test_a_payment_settles_part_of_an_invoice(): void
    {
        $account = $this->addAccount();
        $invoice = $this->addInvoice($account, 500000);

        $this->as($this->patientUser)->postJson('/api/v1/finance/payments/intents', [
            'invoiceId' => $invoice->id,
            'amountMinor' => 200000,
        ])->assertCreated()->assertJsonPath('status', 'paid');

        $this->as($this->patientUser)->getJson("/api/v1/finance/invoicing/{$invoice->id}")
            ->assertOk()
            ->assertJsonPath('amountPaidMinor', 200000)
            ->assertJsonPath('amountDueMinor', 300000)
            ->assertJsonPath('status', 'partially_paid');
    }

    public function test_a_payment_that_covers_the_invoice_settles_it(): void
    {
        $account = $this->addAccount();
        $invoice = $this->addInvoice($account, 500000);

        $this->as($this->patientUser)->postJson('/api/v1/finance/payments/intents', [
            'invoiceId' => $invoice->id,
            'amountMinor' => 500000,
        ])->assertCreated();

        $this->as($this->patientUser)->getJson("/api/v1/finance/invoicing/{$invoice->id}")
            ->assertOk()
            ->assertJsonPath('amountDueMinor', 0)
            ->assertJsonPath('status', 'paid');
    }

    public function test_the_same_idempotency_key_never_charges_twice(): void
    {
        $account = $this->addAccount();
        $invoice = $this->addInvoice($account, 500000);

        $first = $this->as($this->patientUser)->postJson('/api/v1/finance/payments/intents', [
            'invoiceId' => $invoice->id,
            'amountMinor' => 200000,
            'idempotencyKey' => 'key-1',
        ])->assertCreated()->json('id');

        $this->as($this->patientUser)->postJson('/api/v1/finance/payments/intents', [
            'invoiceId' => $invoice->id,
            'amountMinor' => 200000,
            'idempotencyKey' => 'key-1',
        ])->assertCreated()->assertJsonPath('id', $first);

        $this->as($this->patientUser)->getJson("/api/v1/finance/invoicing/{$invoice->id}")
            ->assertOk()->assertJsonPath('amountPaidMinor', 200000);
    }

    public function test_a_payment_cannot_be_more_than_the_invoice_owes(): void
    {
        $account = $this->addAccount();
        $invoice = $this->addInvoice($account, 100000);

        $this->as($this->patientUser)->postJson('/api/v1/finance/payments/intents', [
            'invoiceId' => $invoice->id,
            'amountMinor' => 200000,
        ])->assertStatus(422);
    }

    public function test_a_patient_lists_their_payments(): void
    {
        $account = $this->addAccount();
        $invoice = $this->addInvoice($account, 500000);

        $this->as($this->patientUser)->postJson('/api/v1/finance/payments/intents', [
            'invoiceId' => $invoice->id,
            'amountMinor' => 200000,
        ])->assertCreated();

        $this->as($this->patientUser)->getJson('/api/v1/finance/payments')
            ->assertOk()
            ->assertJsonPath('data.0.amountMinor', 200000)
            ->assertJsonPath('data.0.status', 'paid');
    }

    public function test_another_patient_cannot_read_or_pay_the_invoice(): void
    {
        $account = $this->addAccount();
        $invoice = $this->addInvoice($account, 500000);
        $stranger = User::factory()->create(['name' => 'Una Stranger']);
        $this->as($stranger)->postJson('/api/v1/patients',
            ['displayName' => 'Una Stranger', 'birthDate' => '1988-01-01', 'administrativeGender' => 'female'])->assertCreated();

        $this->as($stranger)->getJson('/api/v1/finance/billing')->assertOk()->assertJsonCount(0, 'data');
        $this->as($stranger)->getJson('/api/v1/finance/invoicing')->assertOk()->assertJsonCount(0, 'data');
        $this->as($stranger)->getJson("/api/v1/finance/invoicing/{$invoice->id}")->assertNotFound();
        $this->as($stranger)->postJson('/api/v1/finance/payments/intents', [
            'invoiceId' => $invoice->id,
            'amountMinor' => 100000,
        ])->assertNotFound();
    }

    public function test_an_account_without_a_patient_profile_is_refused(): void
 {
     $stranger = User::factory()->create(['name' => 'Otto Outsider']);

        $this->as($stranger)->getJson('/api/v1/finance/billing')->assertForbidden();
        $this->as($stranger)->getJson('/api/v1/finance/invoicing')->assertForbidden();
        $this->as($stranger)->getJson('/api/v1/finance/payments')->assertForbidden();
    }

    public function test_a_signed_out_visitor_is_refused(): void
    {
        $this->flushSession();
        $this->app->make('auth')->forgetGuards();

        $this->getJson('/api/v1/finance/billing')->assertUnauthorized();
        $this->getJson('/api/v1/finance/invoicing')->assertUnauthorized();
        $this->getJson('/api/v1/finance/payments')->assertUnauthorized();
    }

    private function addAccount(): BillingAccount
    {
        return BillingAccount::query()->create([
            'patient_id' => $this->patient,
            'workspace_id' => null,
            'currency' => 'BDT',
            'balance_minor' => 0,
        ]);
    }

    /**
     * @param  list<array<string, mixed>>  $items
     */
    private function addInvoice(BillingAccount $account, int $totalMinor, array $items = []): Invoice
    {
        $invoice = Invoice::query()->create([
            'billing_account_id' => $account->id,
            'invoice_number' => 'INV-001',
            'currency' => 'BDT',
            'total_minor' => $totalMinor,
            'status' => 'issued',
            'issued_at' => now(),
            'due_at' => now()->addDays(14),
        ]);

        foreach ($items as $item) {
            \App\Modules\Finance\Invoicing\Models\InvoiceItem::query()->create([
                'invoice_id' => $invoice->id,
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'unit_price_minor' => $item['unitPriceMinor'],
                'total_minor' => $item['quantity'] * $item['unitPriceMinor'],
            ]);
        }

        return $invoice;
    }
}
