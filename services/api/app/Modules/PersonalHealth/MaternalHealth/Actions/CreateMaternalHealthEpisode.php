<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\MaternalHealth\Actions;

use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\PersonalHealth\MaternalHealth\Enums\MaternalEpisodeStatus;
use App\Modules\PersonalHealth\MaternalHealth\Models\MaternalHealthEpisode;
use App\Modules\PersonalHealth\MaternalHealth\Policies\MaternalHealthEpisodePolicy;
use App\Modules\PersonalHealth\MaternalHealth\Requests\StoreMaternalHealthEpisodeRequest;
use App\Modules\Platform\Identity\Models\User;

/** Call inside a transaction. */
final class CreateMaternalHealthEpisode
{
    public function __construct(private MaternalHealthEpisodePolicy $policy, private CareAccess $access) {}

    public function handle(StoreMaternalHealthEpisodeRequest $request, User $user): MaternalHealthEpisode
    {
        $patientId = $request->string('patientId')->toString();
        $workspaceId = $request->string('workspaceId')->toString();
        abort_unless($this->policy->create($user, $patientId, $workspaceId), 403, 'The patient has not agreed that this workspace reads and adds conditions.');
        Patient::query()->lockForUpdate()->findOrFail($patientId);
        abort_if(MaternalHealthEpisode::query()->where('patient_id', $patientId)->where('status', MaternalEpisodeStatus::Active)->exists(), 409, 'A pregnancy of this patient is already followed.');
        $lead = $request->validated('leadProfessionalId');

        return MaternalHealthEpisode::query()->create([
            'patient_id' => $patientId,
            'workspace_id' => $workspaceId,
            'lead_professional_id' => $lead === null ? null : $this->access->teamMember($lead, $workspaceId, 'leadProfessionalId')->id,
            'started_on' => $request->validated('startedOn'),
            'last_menstrual_on' => $request->validated('lastMenstrualOn'),
            'estimated_due_on' => $request->validated('estimatedDueOn'),
        ]);
    }
}
