<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\HealthcareOrganizations\Queries;

use App\Modules\HealthcareNetwork\Professionals\Queries\VerifiedProfessionalQuery;
use App\Modules\Platform\Workspaces\Models\Workspace;
use Illuminate\Database\Eloquent\Builder;

/** Workspaces of an approved organization, or the practice of an approved professional. */
final class ProviderWorkspaceQuery
{
    public function __construct(
        private HealthcareOrganizationQuery $organizations,
        private VerifiedProfessionalQuery $professionals,
    ) {}

    /**
     * @return Builder<Workspace>
     */
    public function reviewed(): Builder
    {
        return Workspace::query()->where('status', 'active')->where(fn ($q) => $q
            ->whereIn('organization_id', $this->organizations->published()->select('organization_id'))
            ->orWhere(fn ($practice) => $practice->whereNull('organization_id')
                ->whereIn('owner_user_id', $this->professionals->published()->select('user_id'))));
    }
}
