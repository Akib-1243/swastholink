<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\HealthcareOrganizations\Queries;

use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Organizations\Models\Organization;
use App\Shared\Support\SearchTerm;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** Reviewed organizations are visible to everyone; unreviewed ones only to their members. */
final class HealthcareOrganizationQuery
{
    /**
     * @param  array{organizationId?: string, search?: string|null, organizationType?: string|null}  $filters
     * @return LengthAwarePaginator<int, HealthcareOrganization>
     */
    public function paginate(User $user, array $filters, bool $mine, int $perPage): LengthAwarePaginator
    {
        $query = $mine ? $this->memberOf($user) : $this->visibleTo($user);
        $query->when($filters['organizationId'] ?? null, fn ($q, $id) => $q->where('organization_id', $id));
        $query->when($filters['organizationType'] ?? null, fn ($q, $type) => $q->where('organization_type', $type));
        if (($filters['search'] ?? null) !== null) {
            $names = Organization::query()->select('id');
            SearchTerm::apply($names, ['name'], $filters['search']);
            $query->whereIn('organization_id', $names);
        }

        return $query->with('organization.workspaces')
            ->orderBy(Organization::query()->select('name')->whereColumn('organizations.id', 'healthcare_organizations.organization_id'))
            ->orderBy('id')->paginate($perPage);
    }

    /**
     * @return Builder<HealthcareOrganization>
     */
    public function visibleTo(User $user): Builder
    {
        return HealthcareOrganization::query()->where(fn ($q) => $q
            ->whereIn('id', $this->published()->select('id'))
            ->orWhereIn('id', $this->memberOf($user)->select('id')));
    }

    /**
     * @return Builder<HealthcareOrganization>
     */
    public function published(): Builder
    {
        return HealthcareOrganization::query()->where('publication_status', 'published')
            ->whereHas('organization', fn ($q) => $q->where('status', 'active'));
    }

    /**
     * @return Builder<HealthcareOrganization>
     */
    public function memberOf(User $user): Builder
    {
        return HealthcareOrganization::query()
            ->whereHas('organization.workspaces.memberships', fn ($q) => $q->where('user_id', $user->id)->eligible());
    }
}
