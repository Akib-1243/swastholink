<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Rehabilitation\Actions;

use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\CareDelivery\CareEpisodes\Services\OpenEpisode;
use App\Modules\CareDelivery\Rehabilitation\Models\RehabilitationSession;
use App\Modules\CareDelivery\Rehabilitation\Requests\StoreRehabilitationSessionRequest;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Timestamp;

/** Numbers the session within its episode. Call inside a transaction. */
final class CreateRehabilitationSession
{
    public function __construct(private OpenEpisode $episodes, private CareAccess $access) {}

    public function handle(StoreRehabilitationSessionRequest $request, User $user): RehabilitationSession
    {
        $episode = $this->episodes->lockFor($user, $request->string('episodeId')->toString());
        $last = RehabilitationSession::query()->where('episode_id', $episode->id)->max('session_number');

        return RehabilitationSession::query()->create([
            'episode_id' => $episode->id,
            'professional_id' => $this->access->teamMember($request->string('professionalId')->toString(), $episode->workspace_id, 'professionalId')->id,
            'scheduled_at' => Timestamp::from($request, 'scheduledAt'),
            'session_number' => (int) $last + 1,
        ]);
    }
}
