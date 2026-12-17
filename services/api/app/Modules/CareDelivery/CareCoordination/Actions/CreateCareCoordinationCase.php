<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareCoordination\Actions;

use App\Modules\CareDelivery\CareCoordination\Models\CareCoordinationCase;
use App\Modules\CareDelivery\CareCoordination\Requests\StoreCareCoordinationCaseRequest;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\CareDelivery\CareEpisodes\Services\OpenEpisode;
use App\Modules\Platform\Identity\Models\User;

/** Call inside a transaction. */
final class CreateCareCoordinationCase
{
    public function __construct(private CareAccess $access, private OpenEpisode $episodes) {}

    public function handle(StoreCareCoordinationCaseRequest $request, User $user): CareCoordinationCase
    {
        $patientId = $request->string('patientId')->toString();
        $workspaceId = $request->string('workspaceId')->toString();
        $this->access->authorizeWrite($user, $patientId, $workspaceId);
        $episodeId = $request->validated('episodeId');
        if ($episodeId !== null) {
            $this->episodes->matching($episodeId, $patientId, $workspaceId);
        }
        $coordinator = $this->access->teamMember($request->string('coordinatorProfessionalId')->toString(), $workspaceId, 'coordinatorProfessionalId');

        return CareCoordinationCase::query()->create([
            'patient_id' => $patientId,
            'workspace_id' => $workspaceId,
            'episode_id' => $episodeId,
            'coordinator_id' => $coordinator->user_id,
            'summary' => $request->validated('summary'),
        ]);
    }
}
