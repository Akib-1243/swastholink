<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Controllers;

use App\Modules\HealthcareNetwork\HealthcareOrganizations\Requests\StoreHealthcareOrganizationRequest;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Services\OrganizationEnrollmentService;
use App\Modules\HealthcareNetwork\Patients\Requests\EnrollPatientRequest;
use App\Modules\HealthcareNetwork\Patients\Services\PatientEnrollmentService;
use App\Modules\HealthcareNetwork\Professionals\Requests\EnrollProfessionalRequest;
use App\Modules\HealthcareNetwork\Professionals\Services\ProfessionalEnrollmentService;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authentication\Services\SessionService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Identity\Requests\UpdateProfileRequest;
use App\Modules\Platform\Identity\Resources\AccountResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class AccountController
{
    public function __construct(
        private readonly SessionService $sessions,
        private readonly AuditService $audit,
        private readonly PatientEnrollmentService $patientEnrollment,
        private readonly ProfessionalEnrollmentService $professionalEnrollment,
        private readonly OrganizationEnrollmentService $organizationEnrollment,
    ) {}

    public function me(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return response()->json((new AccountResource($user))->resolve($request));
    }

    public function updateProfile(UpdateProfileRequest $request): JsonResponse
    {
        $validated = $request->validated();

        /** @var User $user */
        $user = $request->user();
        $user->update(['name' => trim((string) $validated['name'])]);

        $this->audit->record($request, 'account.profile.update', 'user', (string) $user->id, 'success', $user->id);

        return response()->json($this->sessions->build($request, $user->refresh()));
    }

    public function participations(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return response()->json($this->sessions->participationsFor($user));
    }

    public function enrollPatient(EnrollPatientRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        if (! $user->hasVerifiedEmail()) {
            abort(403, 'Email verification is required before enrolling.');
        }

        /** @var array{displayName: string, birthDate?: string|null, administrativeGender?: string|null} $validated */
        $validated = $request->validated();
        $patient = $this->patientEnrollment->enroll($user, $validated);
        $this->audit->record($request, 'onboarding.patient', 'patient', $patient->id, 'success', $user->id);

        return response()->json([
            'id' => $patient->id,
            'kind' => 'patient',
            'status' => $patient->status,
        ], 201);
    }

    public function enrollProfessional(EnrollProfessionalRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        if (! $user->hasVerifiedEmail()) {
            abort(403, 'Email verification is required before enrolling.');
        }

        /** @var array{publicName: string, professionCode: string, credential: array{issuer: string, credentialType: string, identifier: string}} $validated */
        $validated = $request->validated();
        $result = $this->professionalEnrollment->enroll($user, $validated);
        $this->audit->record($request, 'onboarding.professional', 'professional', $result['professional']->id, 'success', $user->id, $result['workspace']->id);

        return response()->json([
            'id' => $result['professional']->id,
            'kind' => 'professional',
            'status' => $result['professional']->publication_status,
            'workspaceId' => $result['workspace']->id,
        ], 201);
    }

    public function enrollOrganization(StoreHealthcareOrganizationRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        if (! $user->hasVerifiedEmail()) {
            abort(403, 'Email verification is required before enrolling.');
        }

        /** @var array{name: string, slug: string, organizationType: string, facility?: array{name: string, city?: string|null}|null} $validated */
        $validated = $request->validated();
        $result = $this->organizationEnrollment->enroll($user, $validated);
        $this->audit->record($request, 'onboarding.organization', 'organization', $result['organization']->id, 'success', $user->id, $result['workspace']->id);

        return response()->json([
            'id' => $result['organization']->id,
            'kind' => 'organization',
            'status' => $result['organization']->status,
            'workspaceId' => $result['workspace']->id,
        ], 201);
    }
}
