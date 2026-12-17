<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEpisodes\Actions;

use App\Modules\CareDelivery\CareEnrollment\Enums\CareEnrollmentStatus;
use App\Modules\CareDelivery\CareEnrollment\Models\CareEnrollment;
use App\Modules\CareDelivery\CareEpisodes\Models\CareEpisode;
use App\Modules\CareDelivery\CareEpisodes\Requests\StoreCareEpisodeRequest;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Timestamp;
use Illuminate\Validation\ValidationException;

/** Call inside a transaction. */
final class CreateCareEpisode
{
    public function __construct(private CareAccess $access) {}

    public function handle(StoreCareEpisodeRequest $request, User $user): CareEpisode
    {
        $patientId = $request->string('patientId')->toString();
        $workspaceId = $request->string('workspaceId')->toString();
        $this->access->authorizeWrite($user, $patientId, $workspaceId);
        $lead = $request->validated('leadProfessionalId');
        $enrollment = $request->validated('enrollmentId');
        if ($enrollment !== null) {
            $this->checkEnrollment($enrollment, $patientId, $workspaceId);
        }

        return CareEpisode::query()->create([
            'patient_id' => $patientId,
            'workspace_id' => $workspaceId,
            'enrollment_id' => $enrollment,
            'lead_professional_id' => $lead === null ? null : $this->access->teamMember($lead, $workspaceId, 'leadProfessionalId')->id,
            'title' => $request->validated('title'),
            'starts_at' => Timestamp::from($request, 'startsAt'),
            'ends_at' => Timestamp::from($request, 'endsAt'),
        ]);
    }

    private function checkEnrollment(string $id, string $patientId, string $workspaceId): void
    {
        $fits = CareEnrollment::query()->whereKey($id)->where('patient_id', $patientId)->where('status', CareEnrollmentStatus::Active)
            ->whereHas('program', fn ($q) => $q->where('workspace_id', $workspaceId))->exists();
        if (! $fits) {
            throw ValidationException::withMessages(['enrollmentId' => ['The patient is not enrolled in this program of the workspace.']]);
        }
    }
}
