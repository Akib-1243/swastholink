<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\FleetManagement\Queries;

use App\Modules\MedicalResponse\FleetManagement\Models\FleetVehicle;
use App\Modules\MedicalResponse\FleetManagement\Policies\FleetVehiclePolicy;
use App\Shared\Records\RecordQuery;

/**
 * The fleet vehicle records a user may see.
 *
 * @extends RecordQuery<FleetVehicle>
 */
final class FleetVehicleQuery extends RecordQuery
{
    protected const array FILTERS = [
        'workspaceId' => 'workspace_id',
        'vehicleType' => 'vehicle_type',
    ];

    protected const ?string SEARCH = null;

    public function __construct(FleetVehiclePolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return FleetVehicle::class;
    }
}
