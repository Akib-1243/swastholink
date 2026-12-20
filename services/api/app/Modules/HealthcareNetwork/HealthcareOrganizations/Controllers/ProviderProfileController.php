<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\HealthcareOrganizations\Controllers;

use App\Modules\HealthcareNetwork\HealthcareOrganizations\Actions\CreateProviderProfile;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Queries\HealthcareOrganizationQuery;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Requests\SaveProviderProfileRequest;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Resources\ProviderProfileResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Organizations\Models\Organization;
use App\Modules\Platform\Verification\Services\VerificationService;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** The healthcare profile of an organization. Its name and members belong to the Platform domain. */
final class ProviderProfileController
{
    public function __construct(
        private HealthcareOrganizationQuery $organizations,
        private VerificationService $verifications,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'organizationId' => ['sometimes', 'uuid'],
            'search' => ['sometimes', 'nullable', 'string', 'max:100'],
            'organizationType' => ['sometimes', 'nullable', Rule::in(HealthcareOrganization::types())],
            'mine' => ['sometimes', 'in:true,false,1,0'],
        ]);

        return Page::response($request, $this->organizations->paginate(
            $request->user(), $filters, $request->boolean('mine'), Page::size($request)), ProviderProfileResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->profile($request, $this->organizations->visibleTo($request->user())->findOrFail($id));
    }

    public function store(SaveProviderProfileRequest $request, CreateProviderProfile $create): JsonResponse
    {
        $profile = $create->handle((string) $request->validated('organizationId'), (string) $request->validated('organizationType'));
        $this->audit->record($request, 'healthcare_organization.create', 'healthcare_organization', $profile->id);

        return $this->profile($request, $profile, 201);
    }

    public function update(SaveProviderProfileRequest $request, string $id): JsonResponse
    {
        $profile = HealthcareOrganization::query()->findOrFail($id);
        // The same row a review request locks, so the type cannot change under a reviewer.
        Organization::query()->whereKey($profile->organization_id)->lockForUpdate()->first();
        $type = (string) ($request->validated('organizationType') ?? $profile->organization_type);
        abort_if($type !== $profile->organization_type && ($profile->refresh()->publication_status !== 'draft'
            || $this->verifications->isAwaitingReview('organization', $profile->organization_id)), 409,
            'Reviewed details cannot be changed while the organization is published or under review.');
        $details = [];
        foreach (['summary' => 'summary', 'ambulanceAvailable' => 'ambulance_available'] as $field => $column) {
            if ($request->has($field)) {
                $details[$column] = $request->validated($field);
            }
        }
        $profile->changeAtVersion($request->integer('version'), ['organization_type' => $type, ...$details]);
        $this->audit->record($request, 'healthcare_organization.update', 'healthcare_organization', $profile->id);

        return $this->profile($request, $profile);
    }

    private function profile(Request $request, HealthcareOrganization $profile, int $status = 200): JsonResponse
    {
        return response()->json((new ProviderProfileResource($profile->load('organization')))->resolve($request), $status);
    }
}
