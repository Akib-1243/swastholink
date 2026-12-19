<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\PrehospitalCare\Queries;

use App\Modules\MedicalResponse\PrehospitalCare\Models\PrehospitalRecord;
use App\Modules\MedicalResponse\PrehospitalCare\Policies\PrehospitalRecordPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The prehospital record records a user may see.
 *
 * @extends RecordQuery<PrehospitalRecord>
 */
final class PrehospitalRecordQuery extends RecordQuery
{
    protected const array FILTERS = [
        'recordId' => 'record_id',
        'responseId' => 'response_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(PrehospitalRecordPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return PrehospitalRecord::class;
    }
}
