<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEpisodes\Queries;

use App\Modules\CareDelivery\CareEpisodes\Models\CareEpisode;
use Illuminate\Database\Eloquent\Builder;

/**
 * @extends CareRecordQuery<CareEpisode>
 */
final class CareEpisodeQuery extends CareRecordQuery
{
    protected function records(): Builder
    {
        return CareEpisode::query();
    }
}
