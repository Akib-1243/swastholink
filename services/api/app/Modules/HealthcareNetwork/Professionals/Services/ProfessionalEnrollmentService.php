<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Professionals\Services;

use App\Modules\HealthcareNetwork\ProfessionalCredentials\Models\ProfessionalCredential;
use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Models\Membership;
use App\Modules\Platform\Verification\Models\VerificationRequest;
use App\Modules\Platform\Workspaces\Models\Workspace;
use Illuminate\Support\Facades\DB;

final class ProfessionalEnrollmentService
{
    /**
     * @param  array{publicName: string, professionCode: string, credential: array{issuer: string, credentialType: string, identifier: string}}  $data
     * @return array{professional: Professional, workspace: Workspace}
     */
    public function enroll(User $user, array $data): array
    {
        if ($user->professional()->exists()) {
            abort(409, 'Professional participation already exists for this account.');
        }

        return DB::transaction(function () use ($user, $data): array {
            $professional = Professional::query()->create([
                'user_id' => $user->id,
                'public_name' => trim($data['publicName']),
                'profession_code' => $data['professionCode'],
                'publication_status' => 'draft',
            ]);

            $credential = ProfessionalCredential::query()->create([
                'professional_id' => $professional->id,
                'issuer' => trim($data['credential']['issuer']),
                'credential_type' => $data['credential']['credentialType'],
                'identifier' => trim($data['credential']['identifier']),
                'status' => 'pending',
            ]);

            $workspace = Workspace::query()->create([
                'owner_user_id' => $user->id,
                'name' => trim($data['publicName']).' Practice',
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
                'subject_user_id' => $user->id,
                'professional_credential_id' => $credential->id,
                'requested_by' => $user->id,
                'status' => 'submitted',
                'version' => 1,
            ]);

            return ['professional' => $professional, 'workspace' => $workspace];
        });
    }
}
