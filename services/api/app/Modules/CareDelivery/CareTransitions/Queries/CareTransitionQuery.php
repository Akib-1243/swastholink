<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareTransitions\Queries;

use App\Modules\CareDelivery\CareEpisodes\Queries\CareRecordQuery;
use App\Modules\CareDelivery\CareTransitions\Models\CareTransition;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Builder;

/**
 * @extends CareRecordQuery<CareTransition>
 */
final class CareTransitionQuery extends CareRecordQuery
{
    /** Also the workspace that is asked, once the patient lets it read care plans. */
    public function visibleTo(User $user): Builder
    {
        return $this->records()->where(fn ($q) => $q
            ->whereIn('care_transitions.id', parent::visibleTo($user)->select('care_transitions.id'))
            ->orWhereExists($this->consents->sharing($user, ClinicalRecordKind::CarePlan, self::PATIENT, 'care_transitions.to_workspace_id')));
    }

    protected function records(): Builder
    {
        return CareTransition::query()->select('care_transitions.*')->with('episode')
            ->join('care_episodes', 'care_episodes.id', '=', 'care_transitions.episode_id');
    }
}
