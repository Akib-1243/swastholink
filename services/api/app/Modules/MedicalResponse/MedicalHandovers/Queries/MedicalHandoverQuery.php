<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\MedicalHandovers\Queries;

use App\Modules\MedicalResponse\MedicalHandovers\Models\MedicalHandover;
use App\Modules\MedicalResponse\MedicalHandovers\Policies\MedicalHandoverPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The medical handover records a user may see.
 *
 * @extends RecordQuery<MedicalHandover>
 */
final class MedicalHandoverQuery extends RecordQuery
{
    protected const array FILTERS = [
        'transferId' => 'transfer_id',
        'responseId' => 'response_id',
        'summaryRecordId' => 'summary_record_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(MedicalHandoverPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return MedicalHandover::class;
    }
}
