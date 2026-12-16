<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\FollowUps\Actions;

use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\CareDelivery\CareEpisodes\Services\CareReferences;
use App\Modules\CareDelivery\CareEpisodes\Services\OpenEpisode;
use App\Modules\CareDelivery\FollowUps\Models\FollowUp;
use App\Modules\CareDelivery\FollowUps\Requests\StoreFollowUpRequest;
use App\Modules\Platform\Identity\Models\User;

/** Call inside a transaction. */
final class CreateFollowUp
{
    public function __construct(private CareAccess $access, private OpenEpisode $episodes, private CareReferences $references) {}

    public function handle(StoreFollowUpRequest $request, User $user): FollowUp
    {
        $patientId = $request->string('patientId')->toString();
        $workspaceId = $request->string('workspaceId')->toString();
        $this->access->authorizeWrite($user, $patientId, $workspaceId);
        $episodeId = $request->validated('episodeId');
        if ($episodeId !== null) {
            $this->episodes->matching($episodeId, $patientId, $workspaceId);
        }
        $encounterId = $request->validated('sourceEncounterId');
        if ($encounterId !== null) {
            $this->references->encounter($user, $encounterId, $patientId, $workspaceId, 'sourceEncounterId');
        }

        return FollowUp::query()->create([
            'patient_id' => $patientId,
            'workspace_id' => $workspaceId,
            'episode_id' => $episodeId,
            'source_encounter_id' => $encounterId,
            'reason' => $request->validated('reason'),
            'due_on' => $request->validated('dueOn'),
        ]);
    }
}
