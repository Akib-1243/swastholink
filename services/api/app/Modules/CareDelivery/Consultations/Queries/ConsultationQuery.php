<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Consultations\Queries;

use App\Modules\CareDelivery\CareEpisodes\Queries\CareRecordQuery;
use App\Modules\CareDelivery\Consultations\Models\Consultation;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Builder;

/**
 * @extends CareRecordQuery<Consultation>
 */
final class ConsultationQuery extends CareRecordQuery
{
    protected const string PATIENT = 'patient_records.patient_id';

    protected const string WORKSPACE = 'patient_records.workspace_id';

    public function visibleTo(User $user): Builder
    {
        return $this->records()->whereIn('encounters.record_id', $this->consents->readable($user)->select('patient_records.id'));
    }

    protected function records(): Builder
    {
        return Consultation::query()->select('consultations.*')->with('encounter.record')
            ->join('encounters', 'encounters.id', '=', 'consultations.encounter_id')
            ->join('patient_records', 'patient_records.id', '=', 'encounters.record_id');
    }
}
