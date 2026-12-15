<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Professionals\Controllers;

use App\Modules\HealthcareNetwork\Professionals\Requests\EnrollProfessionalRequest;
use App\Modules\HealthcareNetwork\Professionals\Services\ProfessionalEnrollmentService;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;

final class ProfessionalEnrollmentController
{
    public function __construct(
        private readonly ProfessionalEnrollmentService $enrollment,
        private readonly AuditService $audit,
    ) {}

    public function store(EnrollProfessionalRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        if (! $user->hasVerifiedEmail()) {
            abort(403, 'Email verification is required before enrolling.');
        }

        /** @var array{publicName: string, professionCode: string, credential: array{issuer: string, credentialType: string, identifier: string}} $validated */
        $validated = $request->validated();
        $result = $this->enrollment->enroll($user, $validated);
        $this->audit->record($request, 'onboarding.professional', 'professional', $result['professional']->id, 'success', $user->id, $result['workspace']->id);

        return response()->json([
            'id' => $result['professional']->id,
            'kind' => 'professional',
            'status' => $result['professional']->publication_status,
            'workspaceId' => $result['workspace']->id,
        ], 201);
    }
}
