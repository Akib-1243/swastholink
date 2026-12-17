<?php

declare(strict_types=1);

namespace App\Modules\Privacy\AccessGrants\Services;

use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Enums\ConsentStatus;
use App\Modules\Privacy\ConsentManagement\Models\Consent;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/**
 * The access the signed-in user has granted to other people.
 *
 * A grant belongs to the patient who gave it. Only the patient who is signed
 * in may read their own grants, so the query always starts from their own
 * patient profile.
 */
final class AccessGrantService
{
    /**
     * The grants of the signed-in patient, newest first.
     *
     * @return LengthAwarePaginator<int, Consent>
     */
    public function paginate(User $user, int $perPage, ?string $status = null): LengthAwarePaginator
    {
        return $this->ownedQuery($user)
            ->when($status !== null && $status !== '', fn (Builder $query) => $query->where('status', $status))
            ->orderByDesc('created_at')->orderBy('id')
            ->paginate($perPage);
    }

    /** One grant of the signed-in patient. Another patient's grant is not found. */
    public function find(User $user, string $id): Consent
    {
        return $this->ownedQuery($user)->findOrFail($id);
    }

    /**
     * Grants the signed-in patient gave, counted by the state they are in.
     *
     * The counts are derived on the server so the page never has to count
     * rows itself.
     *
     * @return array{active: int, expired: int, revoked: int, denied: int, total: int}
     */
    public function counts(User $user): array
    {
        $patientId = $this->ownPatientId($user);

        $counts = Consent::query()
            ->where('patient_id', $patientId)
            ->selectRaw('status, count(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $active = (int) ($counts[ConsentStatus::Active->value] ?? 0);

        // A grant that ran out still sits in the active column until it is swept.
        $expired = Consent::query()
            ->where('patient_id', $patientId)
            ->where('status', ConsentStatus::Active->value)
            ->where('valid_until', '<=', now())
            ->count();

        return [
            'active' => $active - $expired,
            'expired' => $expired,
            'revoked' => (int) ($counts[ConsentStatus::Revoked->value] ?? 0),
            'denied' => (int) ($counts[ConsentStatus::Denied->value] ?? 0),
            'total' => (int) $counts->sum(),
        ];
    }

    /**
     * @return Builder<Consent>
     */
    private function ownedQuery(User $user): Builder
    {
        return Consent::query()->with(['patient', 'recipientUser.professional', 'recipientWorkspace', 'scopes'])
            ->where('patient_id', $this->ownPatientId($user));
    }

    /**
     * The signed-in patient's own profile.
     *
     * A user without a patient profile has no records to share, so the request
     * is refused instead of returning an empty list that hides the reason.
     */
    private function ownPatientId(User $user): string
    {
        $patient = Patient::query()->where('user_id', $user->id)->first();
        abort_if($patient === null, 403, 'You do not have a patient profile.');

        return $patient->id;
    }
}
