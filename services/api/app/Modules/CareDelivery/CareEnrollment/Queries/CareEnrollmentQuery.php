<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEnrollment\Queries;

use App\Modules\CareDelivery\CareEnrollment\Models\CareEnrollment;
use App\Modules\CareDelivery\CareEpisodes\Queries\CareRecordQuery;
use Illuminate\Database\Eloquent\Builder;

/**
 * @extends CareRecordQuery<CareEnrollment>
 */
final class CareEnrollmentQuery extends CareRecordQuery
{
    protected const string PATIENT = 'care_enrollments.patient_id';

    protected const string WORKSPACE = 'care_programs.workspace_id';

    protected function records(): Builder
    {
        return CareEnrollment::query()->select('care_enrollments.*')->with('program')
            ->join('care_programs', 'care_programs.id', '=', 'care_enrollments.program_id');
    }
}
