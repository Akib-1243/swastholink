<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalPractice\Policies;

use App\Modules\HealthcareNetwork\ProfessionalPractice\Models\ProfessionalAffiliation;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/** A professional asks for their own place of work; the workspace confirms it. */
final class ProfessionalPracticePolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    /** Joining a workspace needs an invitation, so only a member can ask. */
    public function create(User $actor, string $workspaceId): bool
    {
        return $actor->professional()->exists() && $this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'workspace.read');
    }

    public function owns(User $actor, ProfessionalAffiliation $affiliation): bool
    {
        return $affiliation->professional?->user_id === $actor->id;
    }

    public function manage(User $actor, ProfessionalAffiliation $affiliation): bool
    {
        return $this->capabilities->hasWorkspaceCapability($actor, $affiliation->workspace_id, 'membership.manage');
    }
}
