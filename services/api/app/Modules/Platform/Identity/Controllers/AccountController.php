<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Controllers;

use App\Modules\HealthcareNetwork\HealthcareFacilities\Models\HealthcareFacility;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\HealthcareNetwork\ProfessionalCredentials\Models\ProfessionalCredential;
use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authentication\Services\SessionPayloadService;
use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Models\Membership;
use App\Modules\Platform\Organizations\Models\Organization;
use App\Modules\Platform\Verification\Models\VerificationRequest;
use App\Modules\Platform\Workspaces\Models\Workspace;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class AccountController
{
    public function __construct(
        private readonly SessionPayloadService $sessions,
        private readonly AuditService $audit,
    ) {}

    public function me(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return response()->json([
            'id' => (string) $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'emailVerified' => $user->hasVerifiedEmail(),
            'status' => $user->status,
        ]);
    }

    public function participations(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return response()->json($this->sessions->participationsFor($user));
    }

    public function enrollPatient(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'displayName' => ['required', 'string', 'max:150'],
            'birthDate' => ['nullable', 'date', 'before_or_equal:today'],
            'administrativeGender' => ['nullable', 'string', 'in:female,male,other,unknown'],
        ]);

        if ($user->patient()->exists()) {
            return response()->json([
                'type' => 'about:blank',
                'title' => 'Conflict',
                'status' => 409,
                'detail' => 'Patient participation already exists for this account.',
            ], 409);
        }

        $patient = DB::transaction(function () use ($user, $validated): Patient {
            $patient = Patient::query()->create([
                'user_id' => $user->id,
                'display_name' => trim((string) $validated['displayName']),
                'birth_date' => $validated['birthDate'] ?? null,
                'administrative_gender' => $validated['administrativeGender'] ?? null,
                'status' => 'active',
            ]);

            $role = Role::query()->where('code', 'patient_self')->first();
            if ($role !== null) {
                $user->roles()->syncWithoutDetaching([$role->id]);
            }

            return $patient;
        });

        $this->audit->record($request, 'onboarding.patient', 'patient', $patient->id, 'success', $user->id);

        return response()->json([
            'id' => $patient->id,
            'kind' => 'patient',
            'status' => $patient->status,
        ], 201);
    }

    public function enrollProfessional(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'publicName' => ['required', 'string', 'max:150'],
            'professionCode' => ['required', 'string', 'in:physician,nurse,pharmacist,dentist,lab_specialist,allied_health'],
            'credential' => ['required', 'array'],
            'credential.issuer' => ['required', 'string', 'max:150'],
            'credential.credentialType' => ['required', 'string', 'in:medical_license,nursing_license,pharmacy_license,specialty_board'],
            'credential.identifier' => ['required', 'string', 'max:120'],
        ]);

        if ($user->professional()->exists()) {
            return response()->json([
                'type' => 'about:blank',
                'title' => 'Conflict',
                'status' => 409,
                'detail' => 'Professional participation already exists for this account.',
            ], 409);
        }

        $result = DB::transaction(function () use ($user, $validated): array {
            $professional = Professional::query()->create([
                'user_id' => $user->id,
                'public_name' => trim((string) $validated['publicName']),
                'profession_code' => (string) $validated['professionCode'],
                'publication_status' => 'draft',
            ]);

            $credential = ProfessionalCredential::query()->create([
                'professional_id' => $professional->id,
                'issuer' => trim((string) $validated['credential']['issuer']),
                'credential_type' => (string) $validated['credential']['credentialType'],
                'identifier' => trim((string) $validated['credential']['identifier']),
                'status' => 'pending',
            ]);

            $workspace = Workspace::query()->create([
                'owner_user_id' => $user->id,
                'name' => trim((string) $validated['publicName']).' Practice',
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

        $this->audit->record($request, 'onboarding.professional', 'professional', $result['professional']->id, 'success', $user->id, $result['workspace']->id);

        return response()->json([
            'id' => $result['professional']->id,
            'kind' => 'professional',
            'status' => $result['professional']->publication_status,
            'workspaceId' => $result['workspace']->id,
        ], 201);
    }

    public function enrollOrganization(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:120', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'organizationType' => ['required', 'string', 'in:hospital,clinic,diagnostic_center,pharmacy,telehealth'],
            'facility' => ['nullable', 'array'],
            'facility.name' => ['required_with:facility', 'string', 'max:150'],
            'facility.city' => ['nullable', 'string', 'max:100'],
        ]);

        $slug = Str::lower(trim((string) $validated['slug']));
        if (Organization::query()->where('slug', $slug)->exists()) {
            return response()->json([
                'type' => 'about:blank',
                'title' => 'Validation failed',
                'status' => 422,
                'message' => 'The given data was invalid.',
                'errors' => ['slug' => ['The organization slug has already been taken.']],
            ], 422);
        }

        $result = DB::transaction(function () use ($user, $validated, $slug): array {
            $organization = Organization::query()->create([
                'name' => trim((string) $validated['name']),
                'slug' => $slug,
                'status' => 'active',
            ]);

            $hcOrg = HealthcareOrganization::query()->create([
                'organization_id' => $organization->id,
                'organization_type' => (string) $validated['organizationType'],
                'publication_status' => 'draft',
            ]);

            if (isset($validated['facility']['name'])) {
                HealthcareFacility::query()->create([
                    'healthcare_organization_id' => $hcOrg->id,
                    'name' => trim((string) $validated['facility']['name']),
                    'city' => isset($validated['facility']['city']) ? trim((string) $validated['facility']['city']) : null,
                    'status' => 'active',
                ]);
            }

            $workspace = Workspace::query()->create([
                'organization_id' => $organization->id,
                'name' => trim((string) $validated['name']).' Workspace',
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

        $this->audit->record($request, 'onboarding.organization', 'organization', $result['organization']->id, 'success', $user->id, $result['workspace']->id);

        return response()->json([
            'id' => $result['organization']->id,
            'kind' => 'organization',
            'status' => $result['organization']->status,
            'workspaceId' => $result['workspace']->id,
        ], 201);
    }
}
