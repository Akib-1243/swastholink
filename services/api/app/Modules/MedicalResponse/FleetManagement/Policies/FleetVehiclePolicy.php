<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\FleetManagement\Policies;

use App\Modules\MedicalResponse\FleetManagement\Models\FleetVehicle;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a fleet vehicle.
 *
 * The verified professionals and managers of the workspace act on these records; readers may read them.
 *
 * @extends RecordPolicy<FleetVehicle>
 */
final class FleetVehiclePolicy extends RecordPolicy
{
    protected const string ACCESS = 'clinical';

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = [];
}
