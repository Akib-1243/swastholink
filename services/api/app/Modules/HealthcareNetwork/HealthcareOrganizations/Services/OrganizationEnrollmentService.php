<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\HealthcareOrganizations\Services;

use App\Modules\HealthcareNetwork\HealthcareFacilities\Models\HealthcareFacility;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Organizations\Actions\CreateOrganization;
use App\Modules\Platform\Organizations\Models\Organization;
use App\Modules\Platform\Verification\Models\VerificationRequest;
use App\Modules\Platform\Workspaces\Models\Workspace;
use Illuminate\Support\Facades\DB;

final class OrganizationEnrollmentService
{
    public function __construct(private CreateOrganization $createOrganization) {}

    /**
     * @param  array{name: string, slug: string, organizationType: string, facility?: array{name: string, city?: string|null}|null}  $data
     * @return array{organization: Organization, workspace: Workspace}
     */
    public function enroll(User $user, array $data): array
    {
        return DB::transaction(function () use ($user, $data): array {
            $created = $this->createOrganization->handle($user, $data['name'], $data['slug']);
            $organization = $created['organization'];

            $hcOrg = HealthcareOrganization::query()->create([
                'organization_id' => $organization->id,
                'organization_type' => $data['organizationType'],
                'publication_status' => 'draft',
            ]);

            if (isset($data['facility']['name'])) {
                HealthcareFacility::query()->create([
                    'healthcare_organization_id' => $hcOrg->id,
                    'name' => trim($data['facility']['name']),
                    'city' => isset($data['facility']['city']) ? trim($data['facility']['city']) : null,
                    'status' => 'active',
                ]);
            }

            VerificationRequest::query()->create([
                'organization_id' => $organization->id,
                'requested_by' => $user->id,
                'status' => 'submitted',
                'version' => 1,
            ]);

            return $created;
        });
    }
}
