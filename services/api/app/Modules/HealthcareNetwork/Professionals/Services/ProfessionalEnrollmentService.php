<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Professionals\Services;

use App\Modules\HealthcareNetwork\ProfessionalCredentials\Enums\CredentialStatus;
use App\Modules\HealthcareNetwork\Professionals\Actions\CreateProfessionalProfile;
use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Verification\Models\VerificationRequest;
use App\Modules\Platform\Workspaces\Models\Workspace;
use Illuminate\Support\Facades\DB;

final class ProfessionalEnrollmentService
{
    public function __construct(private CreateProfessionalProfile $createProfile) {}

    /**
     * @param  array{publicName: string, professionCode: string, credential: array{issuer: string, credentialType: string, identifier: string}}  $data
     * @return array{professional: Professional, workspace: Workspace}
     */
    public function enroll(User $user, array $data): array
    {
        return DB::transaction(function () use ($user, $data): array {
            $created = $this->createProfile->handle($user, $data['publicName'], $data['professionCode']);

            $credential = $created['professional']->credentials()->create([
                'issuer' => trim($data['credential']['issuer']),
                'credential_type' => $data['credential']['credentialType'],
                'identifier' => trim($data['credential']['identifier']),
                'status' => CredentialStatus::Pending->value,
            ]);

            VerificationRequest::query()->create([
                'subject_user_id' => $user->id,
                'professional_credential_id' => $credential->id,
                'requested_by' => $user->id,
                'status' => 'submitted',
                'version' => 1,
            ]);

            return $created;
        });
    }
}
