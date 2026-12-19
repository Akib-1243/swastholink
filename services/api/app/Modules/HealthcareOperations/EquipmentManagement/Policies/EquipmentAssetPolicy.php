<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\EquipmentManagement\Policies;

use App\Modules\HealthcareOperations\EquipmentManagement\Models\EquipmentAsset;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a equipment asset.
 *
 * The verified professionals and managers of the workspace act on these records; readers may read them. A row reaches its workspace through `facility_id healthcare_facilities` → `healthcare_organization_id healthcare_organizations` → `organization_id organizations`.
 *
 * @extends RecordPolicy<EquipmentAsset>
 */
final class EquipmentAssetPolicy extends RecordPolicy
{
    protected const string ACCESS = 'clinical';

    protected const array PATH = [['facility_id', 'healthcare_facilities'], ['healthcare_organization_id', 'healthcare_organizations'], ['organization_id', 'organizations']];

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = [];
}
