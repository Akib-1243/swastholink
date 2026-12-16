<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEpisodes\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Work inside one episode of care. The patient and the workspace come from the episode.
 *
 * @property string $episode_id
 * @property-read CareEpisode $episode
 */
abstract class EpisodeRecord extends CareRecord
{
    /**
     * @return BelongsTo<CareEpisode, $this>
     */
    public function episode(): BelongsTo
    {
        return $this->belongsTo(CareEpisode::class, 'episode_id');
    }

    public function patientId(): string
    {
        return $this->episode->patient_id;
    }

    public function workspaceId(): string
    {
        return $this->episode->workspace_id;
    }
}
