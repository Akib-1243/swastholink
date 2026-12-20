<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\HealthcarePackages\Queries;

use App\Modules\HealthcareAccess\HealthcarePackages\Models\HealthcarePackage;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Queries\ProviderWorkspaceQuery;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Support\SearchTerm;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** Published packages of reviewed providers, plus every package of the user's own workspaces. */
final class HealthcarePackageQuery
{
    public const array DETAILS = ['items.service', 'items.test', 'workspace.organization.healthcareOrganization', 'workspace.owner.professional'];

    public function __construct(private ProviderWorkspaceQuery $providers) {}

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
        return HealthcarePackage::query()->where('publication_status', 'published')->whereNull('platform_suspended_at')
            ->whereIn('workspace_id', $this->providers->reviewed()->select('id'));
    }
}
