<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Caregivers\Actions;

use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\CareDelivery\CareEpisodes\Services\OpenEpisode;
use App\Modules\CareDelivery\Caregivers\Enums\CaregiverAssignmentStatus;
use App\Modules\CareDelivery\Caregivers\Models\CaregiverAssignment;
use App\Modules\CareDelivery\Caregivers\Requests\StoreCaregiverAssignmentRequest;
use App\Modules\Platform\Identity\Models\User;

/** Call inside a transaction. */
final class AssignCaregiver
{
    public function __construct(private OpenEpisode $episodes, private CareAccess $access) {}

    public function handle(StoreCaregiverAssignmentRequest $request, User $user): CaregiverAssignment
    {
        $episode = $this->episodes->lockFor($user, $request->string('episodeId')->toString());
        $caregiver = $this->access->teamMember($request->string('professionalId')->toString(), $episode->workspace_id, 'professionalId');
        abort_if(CaregiverAssignment::query()->where('episode_id', $episode->id)->where('caregiver_user_id', $caregiver->user_id)
            ->where('status', CaregiverAssignmentStatus::Active)->exists(), 409, 'This person already cares for the patient in this episode.');

        return CaregiverAssignment::query()->create([
            'episode_id' => $episode->id,
            'caregiver_user_id' => $caregiver->user_id,
            'role_code' => $request->validated('roleCode'),
            'starts_on' => $request->validated('startsOn'),
            'ends_on' => $request->validated('endsOn'),
        ]);
    }
}
