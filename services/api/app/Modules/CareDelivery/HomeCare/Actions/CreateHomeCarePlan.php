<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\HomeCare\Actions;

use App\Modules\CareDelivery\CareEpisodes\Services\OpenEpisode;
use App\Modules\CareDelivery\HomeCare\Enums\HomeCarePlanStatus;
use App\Modules\CareDelivery\HomeCare\Models\HomeCarePlan;
use App\Modules\CareDelivery\HomeCare\Requests\StoreHomeCarePlanRequest;
use App\Modules\Platform\Identity\Models\User;

/** Call inside a transaction. */
final class CreateHomeCarePlan
{
    public function __construct(private OpenEpisode $episodes) {}

    public function handle(StoreHomeCarePlanRequest $request, User $user): HomeCarePlan
    {
        $episode = $this->episodes->lockFor($user, $request->string('episodeId')->toString());
        abort_if(HomeCarePlan::query()->where('episode_id', $episode->id)->where('status', '!=', HomeCarePlanStatus::Ended)->exists(), 409,
            'This episode already has a home care plan. End it first.');

        return HomeCarePlan::query()->create([
            'episode_id' => $episode->id,
            'instructions' => $request->validated('instructions'),
            'access_notes_encrypted' => $request->validated('accessNotes'),
        ]);
    }
}
