<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Bookings\Services;

use App\Modules\HealthcareAccess\Bookings\Models\Booking;
use App\Modules\HealthcareAccess\Offerings\Models\ServiceOffering;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

/**
 * A patient's own bookings, and the bookings a provider's workspace serves.
 * The patient reads only their own; a provider reads only their workspace's.
 */
final class BookingService
{
    /**
     * @return LengthAwarePaginator<int, Booking>
     */
    public function paginate(User $user, int $perPage, ?string $status = null): LengthAwarePaginator
    {
        return Booking::query()->where('patient_id', $this->ownPatientId($user))
            ->when($status !== null && $status !== '', fn (Builder $query) => $query->where('status', $status))
            ->orderByDesc('created_at')->orderBy('id')
            ->paginate($perPage);
    }

    /**
     * The bookings one workspace serves. The caller has checked that the actor works there.
     *
     * @return LengthAwarePaginator<int, Booking>
     */
    public function paginateForWorkspace(string $workspaceId, int $perPage, ?string $status = null): LengthAwarePaginator
    {
        return Booking::query()->where('workspace_id', $workspaceId)
            ->when($status !== null && $status !== '', fn (Builder $query) => $query->where('status', $status))
            ->orderByDesc('created_at')->orderBy('id')
            ->paginate($perPage);
    }

    /** One booking the workspace serves; one served elsewhere is not found. */
    public function findForWorkspace(string $workspaceId, string $id): Booking
    {
        return Booking::query()->where('workspace_id', $workspaceId)->findOrFail($id);
    }

    /** One booking of the signed-in patient. */
    public function find(User $user, string $id): Booking
    {
        return Booking::query()->where('patient_id', $this->ownPatientId($user))->findOrFail($id);
    }

    /**
     * One booking that the actor may change.
     *
     * The booking may belong to the patient or to the provider that serves it,
     * so the lookup does not narrow to one of them. The policy decides.
     */
    public function findForChange(User $user, string $id): Booking
    {
        return Booking::query()->findOrFail($id);
    }

    /**
     * The signed-in patient's own profile.
     *
     * A patient without an active profile has nothing to book, so the request is refused.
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

    /**
     * The offering the booking names, if it names one that is still offered.
     *
     * A withdrawn offering is not offered any more, so it cannot be booked.
     */
    public function offeredServiceOffering(?string $offeringId): ?ServiceOffering
    {
        if ($offeringId === null) {
            return null;
        }

        return ServiceOffering::query()->where('id', $offeringId)->where('status', 'active')->first();
    }

    /**
     * The workspace that serves the appointment the booking is about.
     *
     * An appointment belongs to one patient, so an appointment of another patient is refused.
     */
    public function appointmentWorkspace(?string $appointmentId, string $patientId): string
    {
        abort_if($appointmentId === null, 422, 'Name the service or the appointment you are booking.');

        $appointment = DB::table('appointments')
            ->where('id', $appointmentId)->where('patient_id', $patientId)->first();

        abort_if($appointment === null, 404, 'That appointment is not yours.');

        return (string) $appointment->workspace_id;
    }
}
