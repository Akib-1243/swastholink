<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\HealthcareOrganizations\Controllers;

use App\Modules\HealthcareNetwork\HealthcareOrganizations\Requests\StoreHealthcareOrganizationRequest;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Services\OrganizationEnrollmentService;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;

final class OrganizationEnrollmentController
{
    public function __construct(
        private readonly OrganizationEnrollmentService $enrollment,
        private readonly AuditService $audit,
    ) {}

    public function store(StoreHealthcareOrganizationRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        if (! $user->hasVerifiedEmail()) {
            abort(403, 'Email verification is required before enrolling.');
        }

        /** @var array{name: string, slug: string, organizationType: string, facility?: array{name: string, city?: string|null}|null} $validated */
        $validated = $request->validated();
        $result = $this->enrollment->enroll($user, $validated);
        $this->audit->record($request, 'onboarding.organization', 'organization', $result['organization']->id, 'success', $user->id, $result['workspace']->id);

        return response()->json([
            'id' => $result['organization']->id,
            'kind' => 'organization',
            'status' => $result['organization']->status,
            'workspaceId' => $result['workspace']->id,
        ], 201);
    }
}
