<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\MaternalHealth\Queries;

use App\Modules\CareDelivery\CareEpisodes\Queries\CareRecordQuery;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\PersonalHealth\MaternalHealth\Models\MaternalHealthEpisode;
use Illuminate\Database\Eloquent\Builder;

/**
 * The patient's own pregnancies, and those of a workspace the patient lets read conditions.
 *
 * @extends CareRecordQuery<MaternalHealthEpisode>
 */
final class MaternalHealthEpisodeQuery extends CareRecordQuery
{
    protected const string PATIENT = 'maternal_health_episodes.patient_id';

    protected const string WORKSPACE = 'maternal_health_episodes.workspace_id';

    protected const ClinicalRecordKind KIND = ClinicalRecordKind::Condition;

    protected function records(): Builder
    {
        return MaternalHealthEpisode::query();
    }
}
