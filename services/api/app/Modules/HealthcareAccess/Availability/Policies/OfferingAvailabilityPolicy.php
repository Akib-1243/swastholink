<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Availability\Policies;

use App\Modules\HealthcareAccess\Availability\Models\OfferingAvailability;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a offering availability.
 *
 * Managers of the workspace change these records; readers may read them. A row reaches its workspace through `service_offering_id service_offerings`.
 *
 * @extends RecordPolicy<OfferingAvailability>
 */
final class OfferingAvailabilityPolicy extends RecordPolicy
{

    protected const array PATH = [['service_offering_id', 'service_offerings']];

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = ['service_offering_id' => 'service_offerings'];
}
