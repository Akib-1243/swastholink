<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\FacilityManagement\Policies;

use App\Modules\HealthcareOperations\FacilityManagement\Models\FacilityMaintenance;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a facility maintenance.
 *
 * The verified professionals and managers of the workspace act on these records; readers may read them. A row reaches its workspace through `facility_id healthcare_facilities` → `healthcare_organization_id healthcare_organizations` → `organization_id organizations`.
 *
 * @extends RecordPolicy<FacilityMaintenance>
 */
final class FacilityMaintenancePolicy extends RecordPolicy
{
    protected const string ACCESS = 'clinical';

    protected const array PATH = [['facility_id', 'healthcare_facilities'], ['healthcare_organization_id', 'healthcare_organizations'], ['organization_id', 'organizations']];

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = [];
}
