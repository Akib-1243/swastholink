<?php

declare(strict_types=1);

namespace App\Modules\Finance\Payments\Services;

use App\Modules\Finance\Invoicing\Models\Invoice;
use App\Modules\Finance\Payments\Models\Payment;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * The payments the signed-in patient made, and the intents they started.
 */
final class PaymentsService
{
    /**
     * @return LengthAwarePaginator<int, Payment>
     */
    public function paginate(User $user, int $perPage): LengthAwarePaginator
    {
        return Payment::query()->where('patient_id', $this->ownPatientId($user))
            ->orderByDesc('created_at')->orderBy('id')
            ->paginate($perPage);
    }

    public function find(User $user, string $id): Payment
    {
        return Payment::query()
            ->where('patient_id', $this->ownPatientId($user))
            ->findOrFail($id);
    }

    /**
     * Starts a payment against an invoice.
     *
     * The same idempotency key always returns the payment that was already
     * made, so a retried request never charges twice.
     *
     * @param  array<string, mixed>  $data
     *
     * @return array{payment: Payment, created: bool}
     */
    public function createIntent(User $user, array $data): array
    {
        $patientId = $this->ownPatientId($user);

        $existing = isset($data['idempotencyKey'])
            ? Payment::query()->where('idempotency_key', $data['idempotencyKey'])->first()
            : null;
        if ($existing !== null) {
            return ['payment' => $existing, 'created' => false];
        }

        $invoice = Invoice::query()->findOrFail($data['invoiceId']);
        abort_unless(
            $invoice->billingAccount()->where('patient_id', $patientId)->exists(),
            404
        );

        $amount = (int) $data['amountMinor'];
        abort_if($amount < 1, 422, 'The payment amount must be more than zero.');
        abort_if(
            $amount > $invoice->amountDueMinor(),
            422,
            'The payment amount is more than the invoice owes.'
        );

        $payment = Payment::query()->create([
            'invoice_id' => $invoice->id,
            'patient_id' => $patientId,
            'provider_reference' => $data['providerReference'] ?? null,
            'idempotency_key' => $data['idempotencyKey'] ?? null,
            'amount_minor' => $amount,
            'currency' => $data['currency'] ?? $invoice->currency,
            'status' => 'paid',
        ]);

        $this->applyToInvoice($invoice, $amount);

        return ['payment' => $payment, 'created' => true];
    }

    /** Records the payment against the invoice and settles what is left. */
    private function applyToInvoice(Invoice $invoice, int $amountMinor): void
    {
        $paid = $invoice->amount_paid_minor + $amountMinor;
        $invoice->forceFill([
            'amount_paid_minor' => $paid,
            'status' => $paid >= $invoice->total_minor ? 'paid' : 'partially_paid',
        ])->save();
    }

    /** The signed-in patient's own id. */
    public function ownPatientId(User $user): string
    {
        $patient = \App\Modules\HealthcareNetwork\Patients\Models\Patient::query()
            ->where('user_id', $user->id)->where('status', 'active')->first();
        abort_if($patient === null, 403, 'You do not have a patient profile.');

        return $patient->id;
    }
}
