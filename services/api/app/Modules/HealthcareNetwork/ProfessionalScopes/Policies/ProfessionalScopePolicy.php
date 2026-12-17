<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalScopes\Policies;

use App\Modules\HealthcareNetwork\ProfessionalScopes\Models\ProfessionalScope;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/** Professionals ask for their own scopes. Someone else, a verification reviewer, decides. */
final class ProfessionalScopePolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    public function create(User $actor): bool
    {
        return $actor->hasVerifiedEmail() && $actor->professional()->exists();
    }

    public function owns(User $actor, ProfessionalScope $scope): bool
    {
        return $scope->professional?->user_id === $actor->id;
    }

    public function review(User $actor): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'verification.review');
    }

    public function decide(User $actor, ProfessionalScope $scope): bool
    {
        return ! $this->owns($actor, $scope) && $this->review($actor);
    }
}
