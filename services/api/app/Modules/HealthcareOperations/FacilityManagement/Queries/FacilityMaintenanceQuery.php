<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\FacilityManagement\Queries;

use App\Modules\HealthcareOperations\FacilityManagement\Models\FacilityMaintenance;
use App\Modules\HealthcareOperations\FacilityManagement\Policies\FacilityMaintenancePolicy;
use App\Shared\Records\RecordQuery;

/**
 * The facility maintenance records a user may see.
 *
 * @extends RecordQuery<FacilityMaintenance>
 */
final class FacilityMaintenanceQuery extends RecordQuery
{
    protected const array FILTERS = [
        'facilityId' => 'facility_id',
        'equipmentId' => 'equipment_id',
        'priority' => 'priority',
    ];

    protected const ?string SEARCH = 'title';

    public function __construct(FacilityMaintenancePolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return FacilityMaintenance::class;
    }
}
