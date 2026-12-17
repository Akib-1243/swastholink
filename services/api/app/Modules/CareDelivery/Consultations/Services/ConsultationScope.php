<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Consultations\Services;

use App\Modules\CareDelivery\Consultations\Models\Consultation;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

/**
 * Who may see a consultation. A patient sees their own; a professional sees
 * the ones they run. Never take the acting party from the request body.
 */
final class ConsultationScope
{
    public function __construct(private ProviderAccess $providers) {}

    public function paginate(Request $request, User $user, ?string $status): LengthAwarePaginator
    {
        $query = Consultation::query()->with('professional')
            ->when($status, fn ($q, $value) => $q->where('status', $value))
            ->orderByDesc('starts_at')->orderBy('id');

        $patient = $this->ownPatient($user);
        $professional = $this->providers->professional($user);

        if ($patient !== null && $professional === null) {
            $query->where('patient_id', $patient->id);
        } elseif ($professional !== null && $patient === null) {
            $query->where('professional_id', $professional->id);
        } elseif ($patient !== null && $professional !== null) {
            $query->where(fn ($q) => $q->where('patient_id', $patient->id)
                ->orWhere('professional_id', $professional->id));
        } else {
            abort(403, 'You have no care relationship.');
        }

        return $query->paginate(Page::size($request));
    }

    public function find(Request $request, User $user, string $id): Consultation
    {
        $consultation = Consultation::query()->with('professional')->findOrFail($id);
        $patient = $this->ownPatient($user);
        $professional = $this->providers->professional($user);

        $ownPatient = $patient !== null && $consultation->patient_id === $patient->id;
        $ownProfessional = $professional !== null && $consultation->professional_id === $professional->id;
        abort_unless($ownPatient || $ownProfessional, 403, 'This consultation is not yours.');

        return $consultation;
    }

    /** The user's own patient profile, or null when they are not a patient. */
    private function ownPatient(User $user): ?Patient
    {
        return Patient::query()->where('user_id', $user->id)->where('status', 'active')->first();
    }
}
