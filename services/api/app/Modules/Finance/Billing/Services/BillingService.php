<?php

declare(strict_types=1);

namespace App\Modules\Finance\Billing\Services;

use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Finance\Billing\Models\BillingAccount;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * The billing accounts of the signed-in patient. Only the patient may read or
 * change their own.
 */
final class BillingService
{
    /**
     * @return LengthAwarePaginator<int, BillingAccount>
     */
    public function paginate(User $user, int $perPage): LengthAwarePaginator
    {
        $patient = $this->ownPatient($user);

        return BillingAccount::query()->where('patient_id', $patient->id)
            ->orderBy('id')
            ->paginate($perPage);
    }

    public function find(User $user, string $id): BillingAccount
    {
        $patient = $this->ownPatient($user);

        return BillingAccount::query()->where('patient_id', $patient->id)->findOrFail($id);
    }

    /** The signed-in patient's own profile. */
    public function ownPatient(User $user): Patient
    {
        $patient = Patient::query()->where('user_id', $user->id)->where('status', 'active')->first();
        abort_if($patient === null, 403, 'You do not have a patient profile.');

        return $patient;
    }
}
