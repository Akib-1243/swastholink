<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEpisodes\Services;

use App\Modules\CareDelivery\CareEpisodes\Models\CareEpisode;
use App\Modules\CareDelivery\CareEpisodes\Queries\CareEpisodeQuery;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Validation\ValidationException;

/** Finds the episode that new work is added to. Call inside a transaction. */
final class OpenEpisode
{
    public function __construct(private CareEpisodeQuery $episodes, private CareAccess $access) {}

    public function lockFor(User $user, string $episodeId): CareEpisode
    {
        $episode = $this->episodes->visibleTo($user)->findOrFail($episodeId);
        $this->access->authorizeWrite($user, $episode->patient_id, $episode->workspace_id);
        CareEpisode::query()->whereKey($episode->id)->lockForUpdate()->sole();
        $episode->refresh();
        abort_unless($episode->isOpen(), 409, 'This episode of care is over.');

        return $episode;
    }

    /** For a record that may name an episode: it must be the same patient's, in the same workspace. */
    public function matching(string $episodeId, string $patientId, string $workspaceId): CareEpisode
    {
        $episode = CareEpisode::query()->where('patient_id', $patientId)->where('workspace_id', $workspaceId)->lockForUpdate()->find($episodeId);
        if ($episode === null) {
            throw ValidationException::withMessages(['episodeId' => ['This episode is not of this patient and workspace.']]);
        }
        abort_unless($episode->isOpen(), 409, 'This episode of care is over.');

        return $episode;
    }
}
