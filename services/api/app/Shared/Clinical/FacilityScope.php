<?php

declare(strict_types=1);

namespace App\Shared\Clinical;

use App\Modules\HealthcareNetwork\HealthcareFacilities\Models\HealthcareFacility;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use App\Modules\Platform\Workspaces\Models\Workspace;

/**
 * Which workspace a facility belongs to.
 *
 * A facility belongs to a healthcare organization, and a workspace belongs to an
 * organization, so the link runs through the organization. A facility with no
 * organization, or an organization with no workspace, is not reachable from
 * any workspace.
 */
final class FacilityScope
{
    /**
     * The workspace that owns this facility, if any.
     */
    public function workspaceIdOf(string $facilityId): ?string
    {
        $facility = HealthcareFacility::query()
            ->whereKey($facilityId)
            ->where('status', 'active')
            ->whereHas('healthcareOrganization', fn ($q) => $q->whereNotNull('organization_id'))
            ->first(['healthcare_organization_id']);

        if ($facility === null) {
            return null;
        }

        $organizationId = HealthcareOrganization::query()
            ->whereKey($facility->healthcare_organization_id)
            ->value('organization_id');

        if ($organizationId === null) {
            return null;
        }

        return Workspace::query()->where('organization_id', $organizationId)->value('id');
    }

    /**
     * The facilities of the workspace.
     *
     * @return list<string>
     */
    public function facilityIdsOf(string $workspaceId): array
    {
        $organizationId = Workspace::query()->whereKey($workspaceId)->value('organization_id');
        if ($organizationId === null) {
            return [];
        }

        return HealthcareFacility::query()
            ->where('status', 'active')
            ->whereHas('healthcareOrganization', fn ($q) => $q->where('organization_id', $organizationId))
            ->pluck('id')
            ->all();
    }
}
