<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Orders\Services;

use App\Modules\HealthcareAccess\Orders\Models\AccessOrder;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * A patient's own orders. Only the patient who placed them may read them.
 */
final class OrderService
{
    /**
     * @return LengthAwarePaginator<int, AccessOrder>
     */
    public function paginate(User $user, int $perPage, ?string $status = null): LengthAwarePaginator
    {
        return AccessOrder::query()->where('patient_id', $this->ownPatientId($user))
            ->when($status !== null && $status !== '', fn ($query) => $query->where('status', $status))
            ->orderByDesc('ordered_at')->orderBy('id')
            ->paginate($perPage);
    }

    /** One order of the signed-in patient, with its lines. */
    public function find(User $user, string $id): AccessOrder
    {
        return AccessOrder::query()->where('patient_id', $this->ownPatientId($user))
            ->with('items')
            ->findOrFail($id);
    }

    /**
     * One order that the actor may change.
     *
     * The order may belong to the patient or to the provider that serves it,
     * so the lookup does not narrow to one of them. The policy decides.
     */
    public function findForChange(User $user, string $id): AccessOrder
    {
        return AccessOrder::query()->with('items')->findOrFail($id);
    }

    /**
     * The signed-in patient's own profile.
     *
     * A patient without an active profile has nothing to order, so the request is refused.
     */
    public function ownPatient(User $user): Patient
    {
        $patient = Patient::query()->where('user_id', $user->id)->where('status', 'active')->first();
        abort_if($patient === null, 403, 'You do not have a patient profile.');

        return $patient;
    }

    private function ownPatientId(User $user): string
    {
        return $this->ownPatient($user)->id;
    }
}
