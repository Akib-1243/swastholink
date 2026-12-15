<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\HealthcarePackages\Queries;

use App\Modules\HealthcareAccess\HealthcarePackages\Models\HealthcarePackage;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Queries\HealthcareOrganizationQuery;
use App\Modules\HealthcareNetwork\Professionals\Queries\VerifiedProfessionalQuery;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Workspaces\Models\Workspace;
use App\Shared\Support\SearchTerm;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** Published packages of reviewed providers, plus every package of the user's own workspaces. */
final class HealthcarePackageQuery
{
    public const array DETAILS = ['items.service', 'items.test', 'workspace.organization.healthcareOrganization', 'workspace.owner.professional'];

    public function __construct(
        private HealthcareOrganizationQuery $organizations,
        private VerifiedProfessionalQuery $professionals,
    ) {}

    /**
     * @param  array{search?: string|null, workspaceId?: string|null, publicationStatus?: string|null}  $filters
     * @return LengthAwarePaginator<int, HealthcarePackage>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        $query = $this->visibleTo($user)
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->where('workspace_id', $id))
            ->when($filters['publicationStatus'] ?? null, fn ($q, $status) => $q->where('publication_status', $status));
        SearchTerm::apply($query, ['name'], $filters['search'] ?? null);

        return $query->orderBy('name')->orderBy('id')->paginate($perPage);
    }

    /**
     * @return Builder<HealthcarePackage>
     */
    public function visibleTo(User $user): Builder
    {
        return HealthcarePackage::query()->with(self::DETAILS)->where(fn ($q) => $q
            ->whereIn('id', $this->published()->select('id'))
            ->orWhereHas('workspace.memberships', fn ($m) => $m->where('user_id', $user->id)->eligible()));
    }

    /**
     * Checked against the provider's standing today, so losing it hides the packages at once.
     *
     * @return Builder<HealthcarePackage>
     */
    public function published(): Builder
    {
        return HealthcarePackage::query()->where('publication_status', 'published')
            ->whereIn('workspace_id', $this->reviewedWorkspaces()->select('id'));
    }

    /**
     * Workspaces of an approved organization, or the practice of an approved professional.
     *
     * @return Builder<Workspace>
     */
    public function reviewedWorkspaces(): Builder
    {
        return Workspace::query()->where('status', 'active')->where(fn ($q) => $q
            ->whereIn('organization_id', $this->organizations->published()->select('organization_id'))
            ->orWhere(fn ($practice) => $practice->whereNull('organization_id')
                ->whereIn('owner_user_id', $this->professionals->published()->select('user_id'))));
    }
}
