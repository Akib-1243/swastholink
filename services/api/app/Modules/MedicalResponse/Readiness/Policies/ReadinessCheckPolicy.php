<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\Readiness\Policies;

use App\Modules\MedicalResponse\Readiness\Models\ReadinessCheck;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a readiness check.
 *
 * The verified professionals and managers of the workspace act on these records; readers may read them.
 *
 * @extends RecordPolicy<ReadinessCheck>
 */
final class ReadinessCheckPolicy extends RecordPolicy
{
    protected const string ACCESS = 'clinical';

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = ['vehicle_id' => 'fleet_vehicles'];
}
