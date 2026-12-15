<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Patients\Controllers;

use App\Modules\HealthcareNetwork\Patients\Requests\EnrollPatientRequest;
use App\Modules\HealthcareNetwork\Patients\Services\PatientEnrollmentService;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;

final class PatientEnrollmentController
{
    public function __construct(
        private readonly PatientEnrollmentService $enrollment,
        private readonly AuditService $audit,
    ) {}

    public function store(EnrollPatientRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        if (! $user->hasVerifiedEmail()) {
            abort(403, 'Email verification is required before enrolling.');
        }

        /** @var array{displayName: string, birthDate?: string|null, administrativeGender?: string|null} $validated */
        $validated = $request->validated();
        $patient = $this->enrollment->enroll($user, $validated);
        $this->audit->record($request, 'onboarding.patient', 'patient', $patient->id, 'success', $user->id);

        return response()->json([
            'id' => $patient->id,
            'kind' => 'patient',
            'status' => $patient->status,
        ], 201);
    }
}
