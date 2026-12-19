<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\HealthcareDirectory\Queries;

use App\Modules\HealthcareNetwork\HealthcareFacilities\Models\HealthcareFacility;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Queries\HealthcareOrganizationQuery;
use App\Modules\HealthcareNetwork\Professionals\Queries\VerifiedProfessionalQuery;
use App\Modules\HealthcareNetwork\Providers\Queries\ProviderProfileQuery;
use App\Shared\Support\SearchTerm;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Facades\DB;

/**
 * One searchable list of everything that is published. It stores nothing and reads each module's own published query,
 * so an entry disappears as soon as its review ends.
 */
final class HealthcareDirectoryQuery
{
    public const array KINDS = ['professional', 'organization', 'facility', 'provider'];

    public function __construct(
        private VerifiedProfessionalQuery $professionals,
        private HealthcareOrganizationQuery $organizations,
        private ProviderProfileQuery $providers,
    ) {}

    /**
     * @param  array{search?: string|null, kind?: string|null, type?: string|null}  $filters
     * @return LengthAwarePaginator<int, \stdClass>
     */
    public function paginate(array $filters, int $perPage): LengthAwarePaginator
    {
        $pattern = SearchTerm::pattern($filters['search'] ?? null);

        return $this->entries()
            ->when($filters['kind'] ?? null, fn ($q, $kind) => $q->where('kind', $kind))
            ->when($filters['type'] ?? null, fn ($q, $type) => $q->where('type', $type))
            ->when($pattern, fn ($q) => $q->whereRaw("lower(name) like ? escape '!'", [$pattern]))
            ->orderBy('name')->orderBy('id')->paginate($perPage);
    }

    public function find(string $id): \stdClass
    {
        $entry = $this->entries()->where('id', $id)->first();
        abort_if($entry === null, 404);

        return $entry;
    }

    /** Every published entry, unpaged; also read by the shared search. */
    public function entries(): QueryBuilder
    {
        $professionals = $this->professionals->published()->toBase()
            ->selectRaw("id, 'professional' as kind, profession_code as type, public_name as name, slug, null as district");
        $organizations = $this->organizations->published()->join('organizations', 'organizations.id', '=', 'healthcare_organizations.organization_id')->toBase()
            ->selectRaw("healthcare_organizations.id, 'organization' as kind, organization_type as type, organizations.name, organizations.slug, null as district");
        $facilities = HealthcareFacility::query()->where('status', 'active')
            ->whereIn('healthcare_organization_id', $this->organizations->published()->select('id'))->toBase()
            ->selectRaw("id, 'facility' as kind, null as type, name, slug, district");
        $providers = $this->providers->published()->toBase()
            ->selectRaw("id, 'provider' as kind, null as type, public_name as name, slug, null as district");

        return DB::query()->fromSub($professionals->unionAll($organizations)->unionAll($facilities)->unionAll($providers), 'entries');
    }
}
