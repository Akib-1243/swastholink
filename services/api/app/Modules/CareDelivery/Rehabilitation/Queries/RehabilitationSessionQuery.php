<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Rehabilitation\Queries;

use App\Modules\CareDelivery\CareEpisodes\Queries\CareRecordQuery;
use App\Modules\CareDelivery\Rehabilitation\Models\RehabilitationSession;
use Illuminate\Database\Eloquent\Builder;

/**
 * @extends CareRecordQuery<RehabilitationSession>
 */
final class RehabilitationSessionQuery extends CareRecordQuery
{
    protected function records(): Builder
    {
        return RehabilitationSession::query()->select('rehabilitation_sessions.*')->with('episode')
            ->join('care_episodes', 'care_episodes.id', '=', 'rehabilitation_sessions.episode_id');
    }
}
