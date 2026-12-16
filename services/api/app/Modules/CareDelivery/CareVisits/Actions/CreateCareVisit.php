<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareVisits\Actions;

use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\CareDelivery\CareEpisodes\Services\OpenEpisode;
use App\Modules\CareDelivery\CareVisits\Models\CareVisit;
use App\Modules\CareDelivery\CareVisits\Requests\StoreCareVisitRequest;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Timestamp;

/** Call inside a transaction. */
final class CreateCareVisit
{
    public function __construct(private OpenEpisode $episodes, private CareAccess $access) {}

    public function handle(StoreCareVisitRequest $request, User $user): CareVisit
    {
        $episode = $this->episodes->lockFor($user, $request->string('episodeId')->toString());

        return CareVisit::query()->create([
            'episode_id' => $episode->id,
            'professional_id' => $this->access->teamMember($request->string('professionalId')->toString(), $episode->workspace_id, 'professionalId')->id,
            'scheduled_at' => Timestamp::from($request, 'scheduledAt'),
        ]);
    }
}
