<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\HealthcareFacilities\Queries;

use App\Modules\HealthcareNetwork\HealthcareFacilities\Models\HealthcareFacility;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Queries\HealthcareOrganizationQuery;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Support\SearchTerm;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** Active facilities of reviewed organizations, plus every facility of the user's own organizations. */
final class FacilityQuery
{
    public function __construct(private HealthcareOrganizationQuery $organizations) {}

    /**
     * @param  array{search?: string|null, district?: string|null, healthcareOrganizationId?: string|null}  $filters
     * @return LengthAwarePaginator<int, HealthcareFacility>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        $query = $this->visibleTo($user)
            ->when($filters['healthcareOrganizationId'] ?? null, fn ($q, $id) => $q->where('healthcare_organization_id', $id))
            ->when($filters['district'] ?? null, fn ($q, $district) => $q->where('district', $district));
        SearchTerm::apply($query, ['name'], $filters['search'] ?? null);

        return $query->orderBy('name')->orderBy('id')->paginate($perPage);
    }

    /**
     * @return Builder<HealthcareFacility>
     */
    public function visibleTo(User $user): Builder
    {
        return HealthcareFacility::query()->where(fn ($q) => $q
            ->where(fn ($public) => $public->where('status', 'active')
                ->whereIn('healthcare_organization_id', $this->organizations->published()->select('id')))
            ->orWhereIn('healthcare_organization_id', $this->organizations->memberOf($user)->select('id')));
    }
}
