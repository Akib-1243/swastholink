<?php

declare(strict_types=1);

namespace App\Modules\Finance\Invoicing\Services;

use App\Modules\Finance\Billing\Models\BillingAccount;
use App\Modules\Finance\Invoicing\Models\Invoice;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * The invoices on the signed-in patient's own billing accounts.
 */
final class InvoicingService
{
    /**
     * @return LengthAwarePaginator<int, Invoice>
     */
    public function paginate(User $user, int $perPage): LengthAwarePaginator
    {
        $accountIds = $this->accountIdsFor($user);

        return Invoice::query()->whereIn('billing_account_id', $accountIds)
            ->orderByDesc('issued_at')->orderBy('id')
            ->paginate($perPage);
    }

    public function find(User $user, string $id): Invoice
    {
        $invoice = Invoice::query()->findOrFail($id);
        abort_if(
            !$this->accountIdsFor($user)->contains($invoice->billing_account_id),
            404
        );

        return $invoice;
    }

    /** The billing accounts of the signed-in patient. */
    public function accountIdsFor(User $user): \Illuminate\Support\Collection
    {
        $patientId = $this->ownPatientId($user);

        return BillingAccount::query()->where('patient_id', $patientId)->pluck('id');
    }

    private function ownPatientId(User $user): string
    {
        $patient = \App\Modules\HealthcareNetwork\Patients\Models\Patient::query()
            ->where('user_id', $user->id)->where('status', 'active')->first();
        abort_if($patient === null, 403, 'You do not have a patient profile.');

        return $patient->id;
    }
}
