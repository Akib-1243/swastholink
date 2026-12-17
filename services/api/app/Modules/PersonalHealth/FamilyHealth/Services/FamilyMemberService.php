<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\FamilyHealth\Services;

use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\HealthcareNetwork\Patients\Queries\PatientQuery;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\PersonalHealth\FamilyHealth\Models\FamilyMember;
use App\Shared\Http\Page;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/**
 * A patient's own family list. Only the patient, or somebody the patient
 * named as a delegate, may read or change it.
 */
final class FamilyMemberService
{
    public function __construct(private PatientQuery $patients) {}

    /**
     * @return LengthAwarePaginator<int, FamilyMember>
     */
    public function paginate(User $user, int $perPage, bool $emergencyOnly = false): LengthAwarePaginator
    {
        $patient = $this->ownPatient($user);

        return FamilyMember::query()->where('patient_id', $patient->id)
            ->whereNull('revoked_at')
            ->when($emergencyOnly, fn ($query) => $query->where('is_emergency_contact', true))
            ->orderBy('is_emergency_primary', 'desc')->orderBy('display_name')->orderBy('id')
            ->paginate($perPage);
    }

    public function find(User $user, string $id): FamilyMember
    {
        $patient = $this->ownPatient($user);
        $member = FamilyMember::query()->where('patient_id', $patient->id)->findOrFail($id);
        abort_if($member->revoked_at !== null, 404);

        return $member;
    }

    /** The signed-in patient's own profile. A family member without one has nothing here. */
    public function ownPatient(User $user): Patient
    {
        $patient = Patient::query()->where('user_id', $user->id)->where('status', 'active')->first();
        abort_if($patient === null, 403, 'You do not have a patient profile.');

        return $patient;
    }

    /**
     * @param  Builder<FamilyMember>  $query
     */
    public function emergencyContacts(Builder $query): Builder
    {
        return $query->where('is_emergency_contact', true)->whereNull('revoked_at');
    }
}
