<?php

declare(strict_types=1);

namespace App\Modules\Finance\Receivables\Services;

use App\Modules\Finance\Billing\Models\BillingAccount;
use App\Modules\Finance\Invoicing\Models\Invoice;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Money owed, read from the invoices and their payments.
 *
 * A receivable is deliberately not stored. The database design records that a
 * stored copy could disagree with the invoice, so the amount owed is always
 * derived: the invoice total minus what has been paid against it.
 */
final class ReceivablesService
{
    /**
     * The receivables of the signed-in patient's own billing accounts.
     *
     * @return LengthAwarePaginator<int, Invoice>
     */
    public function paginate(User $user, int $perPage): LengthAwarePaginator
    {
        $accountIds = $this->accountIdsFor($user);

        return Invoice::query()->whereIn('billing_account_id', $accountIds)
            ->orderByDesc('issued_at')->orderBy('id')
            ->paginate($perPage);
    }

    /**
     * One receivable. The invoice must belong to the signed-in patient's own
     * billing account, so another patient's money is never readable.
     */
    public function find(User $user, string $id): Invoice
    {
        $invoice = Invoice::query()->findOrFail($id);
        abort_unless(
            $this->accountIdsFor($user)->contains($invoice->billing_account_id),
            404
        );

        return $invoice;
    }

    /** The billing accounts of the signed-in patient. */
    public function accountIdsFor(User $user): \Illuminate\Support\Collection
    {
        return BillingAccount::query()
            ->where('patient_id', $this->ownPatientId($user))
            ->pluck('id');
    }

    /** The signed-in patient's own id. */
    private function ownPatientId(User $user): string
    {
        $patient = Patient::query()
            ->where('user_id', $user->id)->where('status', 'active')->first();
        abort_if($patient === null, 403, 'You do not have a patient profile.');

        return $patient->id;
    }
}
