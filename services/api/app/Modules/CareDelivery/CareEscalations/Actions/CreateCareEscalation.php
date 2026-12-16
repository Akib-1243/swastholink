<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEscalations\Actions;

use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\CareDelivery\CareEpisodes\Services\OpenEpisode;
use App\Modules\CareDelivery\CareEscalations\Models\CareEscalation;
use App\Modules\CareDelivery\CareEscalations\Requests\StoreCareEscalationRequest;
use App\Modules\Platform\Identity\Models\User;

/** Call inside a transaction. */
final class CreateCareEscalation
{
    public function __construct(private OpenEpisode $episodes, private CareAccess $access) {}

    public function handle(StoreCareEscalationRequest $request, User $user): CareEscalation
    {
        $episode = $this->episodes->lockFor($user, $request->string('episodeId')->toString());
        $assignee = $request->validated('assignedProfessionalId');

        return CareEscalation::query()->create([
            'episode_id' => $episode->id,
            'reason_code' => $request->validated('reasonCode'),
            'severity' => $request->validated('severity'),
            'raised_by' => $user->id,
            'assigned_to' => $assignee === null ? null : $this->access->teamMember($assignee, $episode->workspace_id, 'assignedProfessionalId')->user_id,
            'raised_at' => now(),
        ]);
    }
}
