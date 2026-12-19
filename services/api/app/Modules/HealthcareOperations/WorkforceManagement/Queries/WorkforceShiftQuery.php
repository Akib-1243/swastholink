<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\WorkforceManagement\Queries;

use App\Modules\HealthcareOperations\WorkforceManagement\Models\WorkforceShift;
use App\Modules\HealthcareOperations\WorkforceManagement\Policies\WorkforceShiftPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The workforce shift records a user may see.
 *
 * @extends RecordQuery<WorkforceShift>
 */
final class WorkforceShiftQuery extends RecordQuery
{
    protected const array FILTERS = [
        'membershipId' => 'membership_id',
        'departmentId' => 'department_id',
        'shiftType' => 'shift_type',
    ];

    protected const ?string SEARCH = null;

    public function __construct(WorkforceShiftPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return WorkforceShift::class;
    }
}
