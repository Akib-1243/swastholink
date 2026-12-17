<?php

declare(strict_types=1);

namespace Tests\Feature\Finance;

use App\Modules\Finance\Billing\Models\BillingAccount;
use App\Modules\Finance\Invoicing\Models\Invoice;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

/**
 * A receivable is money owed. It is not stored: it is read from the invoices
 * and their payments, so it can never disagree with the invoice it comes from.
 */
final class ReceivablesTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCareScenario();
    }

    public function test_a_patient_lists_the_money_they_owe(): void
    {
        $account = $this->addAccount();
        $this->addInvoice($account, 500000);

        $this->as($this->patientUser)->getJson('/api/v1/finance/receivables')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.invoiceNumber', 'INV-001')
            ->assertJsonPath('data.0.totalMinor', 500000)
            ->assertJsonPath('data.0.amountPaidMinor', 0)
            ->assertJsonPath('data.0.amountDueMinor', 500000)
            ->assertJsonPath('data.0.status', 'outstanding')
            ->assertJsonPath('data.0.currency', 'BDT');
    }

    public function test_a_receivable_is_read_as_one_invoice(): void
    {
        $account = $this->addAccount();
        $invoice = $this->addInvoice($account, 300000);

        $this->as($this->patientUser)->getJson("/api/v1/finance/receivables/{$invoice->id}")
            ->assertOk()
            ->assertExactJsonStructure([
                'id', 'invoiceId', 'invoiceNumber', 'currency', 'totalMinor',
                'amountPaidMinor', 'amountDueMinor', 'status', 'issuedAt', 'dueAt',
            ])
            ->assertJsonPath('invoiceId', $invoice->id)
            ->assertJsonPath('amountDueMinor', 300000);
    }

    public function test_a_part_paid_invoice_shows_what_is_still_owed(): void
    {
        $account = $this->addAccount();
        $invoice = $this->addInvoice($account, 500000);

        $this->as($this->patientUser)->postJson('/api/v1/finance/payments/intents', [
            'invoiceId' => $invoice->id,
            'amountMinor' => 200000,
        ])->assertCreated();

        $this->as($this->patientUser)->getJson("/api/v1/finance/receivables/{$invoice->id}")
            ->assertOk()
            ->assertJsonPath('amountPaidMinor', 200000)
            ->assertJsonPath('amountDueMinor', 300000)
            ->assertJsonPath('status', 'partially_paid');
    }

    public function test_a_fully_paid_invoice_owes_nothing(): void
    {
        $account = $this->addAccount();
        $invoice = $this->addInvoice($account, 500000);

        $this->as($this->patientUser)->postJson('/api/v1/finance/payments/intents', [
            'invoiceId' => $invoice->id,
            'amountMinor' => 500000,
        ])->assertCreated();

        $this->as($this->patientUser)->getJson("/api/v1/finance/receivables/{$invoice->id}")
            ->assertOk()
            ->assertJsonPath('amountDueMinor', 0)
            ->assertJsonPath('status', 'settled');
    }

    public function test_a_void_invoice_owes_nothing(): void
    {
        $account = $this->addAccount();
        $invoice = $this->addInvoice($account, 500000);
        $invoice->forceFill(['status' => 'void'])->save();

        $this->as($this->patientUser)->getJson("/api/v1/finance/receivables/{$invoice->id}")
            ->assertOk()
            ->assertJsonPath('amountDueMinor', 0)
            ->assertJsonPath('status', 'void');
    }

    public function test_a_receivable_is_never_stored(): void
    {
        $account = $this->addAccount();
        $this->addInvoice($account, 500000);

        // The money owed is derived, so no receivable table may exist.
        $this->assertFalse(
            \Illuminate\Support\Facades\Schema::hasTable('receivables'),
            'A receivable must be derived from the invoices, never stored.'
        );
    }

    public function test_another_patient_cannot_read_the_receivable(): void
    {
        $account = $this->addAccount();
        $invoice = $this->addInvoice($account, 500000);
        $stranger = User::factory()->create(['name' => 'Una Stranger']);
        $this->as($stranger)->postJson('/api/v1/patients',
            ['displayName' => 'Una Stranger', 'birthDate' => '1988-01-01', 'administrativeGender' => 'female'])->assertCreated();

        $this->as($stranger)->getJson('/api/v1/finance/receivables')->assertOk()->assertJsonCount(0, 'data');
        $this->as($stranger)->getJson("/api/v1/finance/receivables/{$invoice->id}")->assertNotFound();
    }

    public function test_an_account_without_a_patient_profile_is_refused(): void
    {
        $stranger = User::factory()->create(['name' => 'Otto Outsider']);

        $this->as($stranger)->getJson('/api/v1/finance/receivables')->assertForbidden();
    }

    public function test_a_signed_out_visitor_is_refused(): void
    {
        $this->flushSession();
        $this->app->make('auth')->forgetGuards();

        $this->getJson('/api/v1/finance/receivables')->assertUnauthorized();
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

    private function addInvoice(BillingAccount $account, int $totalMinor): Invoice
    {
        return Invoice::query()->create([
            'billing_account_id' => $account->id,
            'invoice_number' => 'INV-001',
            'currency' => 'BDT',
            'total_minor' => $totalMinor,
            'status' => 'issued',
            'issued_at' => now(),
            'due_at' => now()->addDays(14),
        ]);
    }
}
