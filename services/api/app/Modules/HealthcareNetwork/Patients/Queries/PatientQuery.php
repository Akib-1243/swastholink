<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Patients\Queries;

use App\Modules\HealthcareNetwork\PatientConnections\Queries\ProfessionalConnectionQuery;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;
use App\Shared\Support\SearchTerm;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** The user's own profile, and the patients who are connected to or share records with them. */
final class PatientQuery
{
    public function __construct(
        private ProfessionalConnectionQuery $connections,
        private ConsentEvaluationService $consents,
    ) {}

    /**
     * @return LengthAwarePaginator<int, Patient>
     */
    public function paginate(User $user, ?string $search, int $perPage, ?string $workspaceId = null): LengthAwarePaginator
    {
        $query = $this->visibleTo($user, $workspaceId);
        SearchTerm::apply($query, ['display_name'], $search);

        return $query->orderBy('display_name')->orderBy('id')->paginate($perPage);
    }

    /**
     * @return Builder<Patient>
     */
    public function visibleTo(User $user, ?string $workspaceId = null): Builder
    {
        $consents = $this->consents->activeFor($user);

        if ($workspaceId !== null) {
            $consents->where('recipient_workspace_id', $workspaceId);

            return Patient::query()->select('patients.*')->where('status', 'active')
                ->addSelect(['consented' => $consents->clone()->selectRaw('count(*)')->whereColumn('consent_grants.patient_id', 'patients.id')])
                ->where(fn ($q) => $q->whereIn('id', $this->connections->forProvider($user)->where('workspace_id', $workspaceId)->where('status', 'accepted')->select('patient_id'))
                    ->orWhereIn('id', $consents->clone()->select('patient_id')));
        }

        return Patient::query()->select('patients.*')
            ->addSelect(['consented' => $consents->clone()->selectRaw('count(*)')->whereColumn('consent_grants.patient_id', 'patients.id')])
            ->where(fn ($q) => $q->where('user_id', $user->id)
                ->orWhere(fn ($others) => $others->where('status', 'active')->where(fn ($shared) => $shared
                    ->whereIn('id', $this->connections->forProvider($user)->where('status', 'accepted')->select('patient_id'))
                    ->orWhereIn('id', $consents->clone()->select('patient_id')))));
    }

    /** The patient, for a view of their health. Being connected is not enough. */
    public function sharingWith(User $user, string $id): Patient
    {
        $patient = $this->visibleTo($user)->findOrFail($id);
        abort_unless($patient->user_id === $user->id || $patient->consented > 0, 403, 'The patient has not shared health records with you.');

        return $patient;
    }
}
