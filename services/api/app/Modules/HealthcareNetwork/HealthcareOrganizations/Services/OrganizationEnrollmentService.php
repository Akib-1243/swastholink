<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\HealthcareOrganizations\Services;

use App\Modules\HealthcareNetwork\HealthcareFacilities\Models\HealthcareFacility;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Models\Membership;
use App\Modules\Platform\Organizations\Models\Organization;
use App\Modules\Platform\Verification\Models\VerificationRequest;
use App\Modules\Platform\Workspaces\Models\Workspace;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class OrganizationEnrollmentService
{
    /**
     * @param  array{name: string, slug: string, organizationType: string, facility?: array{name: string, city?: string|null}|null}  $data
     * @return array{organization: Organization, workspace: Workspace}
     */
    public function enroll(User $user, array $data): array
    {
        $slug = Str::lower(trim($data['slug']));
        if (Organization::query()->where('slug', $slug)->exists()) {
            throw ValidationException::withMessages([
                'slug' => ['The organization slug has already been taken.'],
            ]);
        }

        return DB::transaction(function () use ($user, $data, $slug): array {
            $organization = Organization::query()->create([
                'name' => trim($data['name']),
                'slug' => $slug,
                'status' => 'active',
            ]);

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

            $workspace = Workspace::query()->create([
                'organization_id' => $organization->id,
                'name' => trim($data['name']).' Workspace',
                'status' => 'active',
            ]);

            $membership = Membership::query()->create([
                'workspace_id' => $workspace->id,
                'user_id' => $user->id,
                'status' => 'active',
                'joined_at' => now(),
            ]);

            $ownerRole = Role::query()->where('code', 'workspace_owner')->first();
            if ($ownerRole !== null) {
                $membership->roles()->syncWithoutDetaching([$ownerRole->id]);
            }

            VerificationRequest::query()->create([
                'organization_id' => $organization->id,
                'requested_by' => $user->id,
                'status' => 'submitted',
                'version' => 1,
            ]);

            return ['organization' => $organization, 'workspace' => $workspace];
        });
    }
}
