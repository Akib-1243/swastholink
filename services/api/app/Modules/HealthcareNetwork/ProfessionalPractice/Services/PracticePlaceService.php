<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalPractice\Services;

use App\Modules\HealthcareNetwork\HealthcareFacilities\Models\HealthcareFacility;
use App\Modules\HealthcareNetwork\ProfessionalPractice\Enums\AffiliationStatus;
use App\Modules\HealthcareNetwork\ProfessionalPractice\Models\ProfessionalAffiliation;
use App\Modules\Platform\Organizations\Models\Department;
use App\Modules\Platform\Workspaces\Models\Workspace;
use Illuminate\Validation\ValidationException;

/** The facility and department must belong to the organization of the workspace. */
final class PracticePlaceService
{
    public function check(string $workspaceId, ?string $facilityId, ?string $departmentId): void
    {
        $organizationId = Workspace::query()->whereKey($workspaceId)->value('organization_id');
        if ($facilityId !== null && ($organizationId === null || ! HealthcareFacility::query()->whereKey($facilityId)->where('status', 'active')
            ->whereHas('healthcareOrganization', fn ($q) => $q->where('organization_id', $organizationId))->exists())) {
            throw ValidationException::withMessages(['facilityId' => ['This facility does not belong to the workspace.']]);
        }
        if ($departmentId !== null && ($organizationId === null || ! Department::query()->whereKey($departmentId)
            ->where('status', 'active')->where('organization_id', $organizationId)->exists())) {
            throw ValidationException::withMessages(['departmentId' => ['This department does not belong to the workspace.']]);
        }
    }

    /** One open record for each professional, workspace and facility. */
    public function isTaken(string $professionalId, string $workspaceId, ?string $facilityId, ?string $exceptId = null): bool
    {
        return ProfessionalAffiliation::query()->where('professional_id', $professionalId)->where('workspace_id', $workspaceId)
            ->where('facility_id', $facilityId)->where('status', '!=', AffiliationStatus::Ended)
            ->when($exceptId, fn ($q) => $q->whereKeyNot($exceptId))->exists();
    }
}
