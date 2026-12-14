<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Policies;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Services\OrganizationMembershipService;
use App\Modules\Platform\Verification\Models\VerificationRequest;
use App\Modules\Platform\Verification\Policies\VerificationPolicy;
use Illuminate\Support\Str;

final class ReplayPolicy
{
    public function __construct(
        private readonly OrganizationMembershipService $memberships,
        private readonly VerificationPolicy $verification,
    ) {}

    /** @param array<string, mixed> $body */
    public function allows(User $actor, string $route, array $body): bool
    {
        $id = $body['id'] ?? null;
        if (! is_string($id) || ! Str::isUuid($id)) {
            return false;
        }

        if ($route === 'api/v1/platform/organizations/{id}/workspaces') {
            return $this->memberships->isActiveMember($actor, $id) && $this->memberships->ownsOrganization($actor, $body['organizationId']);
        }
        if ($route === 'api/v1/onboarding/patient') {
            return $actor->hasVerifiedEmail() && $actor->patient()->whereKey($id)->exists();
        }
        if (in_array($route, ['api/v1/onboarding/organization', 'api/v1/onboarding/professional'], true)) {
            $workspace = $body['workspaceId'] ?? null;

            return $actor->hasVerifiedEmail() && is_string($workspace) && Str::isUuid($workspace)
                && $this->memberships->isActiveMember($actor, $workspace);
        }

        if (in_array($route, ['api/v1/memberships', 'api/v1/memberships/{id}/revoke'], true)) {
            $membership = $this->memberships->findWithRoles($id);

            if ($membership === null) {
                return false;
            }

            return $route === 'api/v1/memberships'
                ? $actor->can('create', [get_class($membership), $membership->workspace_id])
                : $actor->can('revoke', $membership);
        }

        if (in_array($route, ['api/v1/verification-requests', 'api/v1/verification-requests/{id}/approve', 'api/v1/verification-requests/{id}/reject'], true)) {
            $verification = VerificationRequest::query()->find($id);
            if (! $verification instanceof VerificationRequest) {
                return false;
            }

            if ($route === 'api/v1/verification-requests') {
                return $verification->requested_by === $actor->id && ($verification->organization_id === null
                    ? $actor->professional()->exists()
                    : $this->memberships->ownsOrganization($actor, $verification->organization_id));
            }

            return $this->verification->review($actor, $verification);
        }

        return false;
    }
}
