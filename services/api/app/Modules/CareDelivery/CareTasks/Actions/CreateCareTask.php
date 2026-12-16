<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareTasks\Actions;

use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\CareDelivery\CareEpisodes\Services\OpenEpisode;
use App\Modules\CareDelivery\CareTasks\Models\CareTask;
use App\Modules\CareDelivery\CareTasks\Requests\StoreCareTaskRequest;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Timestamp;

/** Call inside a transaction. */
final class CreateCareTask
{
    public function __construct(private OpenEpisode $episodes, private CareAccess $access) {}

    public function handle(StoreCareTaskRequest $request, User $user): CareTask
    {
        $episode = $this->episodes->lockFor($user, $request->string('episodeId')->toString());
        $assignee = $request->validated('assignedProfessionalId');

        return CareTask::query()->create([
            'episode_id' => $episode->id,
            'assigned_to' => $assignee === null ? null : $this->access->teamMember($assignee, $episode->workspace_id, 'assignedProfessionalId')->user_id,
            'title' => $request->validated('title'),
            'details' => $request->validated('details'),
            'due_at' => Timestamp::from($request, 'dueAt'),
        ]);
    }
}
