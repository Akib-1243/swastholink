<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Discovery\Services;

use App\Modules\Diagnostics\TestCatalog\Models\DiagnosticTest;
use App\Modules\HealthcareAccess\HealthcarePackages\Models\HealthcarePackage;
use App\Modules\HealthcareAccess\HealthcarePackages\Queries\HealthcarePackageQuery;
use App\Modules\HealthcareAccess\ServiceCatalog\Models\HealthcareService;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Queries\HealthcareOrganizationQuery;
use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use App\Modules\HealthcareNetwork\Professionals\Queries\VerifiedProfessionalQuery;
use App\Modules\HealthcareNetwork\Specialties\Models\Specialty;
use App\Shared\Support\SearchTerm;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use stdClass;

/**
 * What a visitor who is not signed in may find.
 *
 * Each method starts from the owning module's "published" rule, so nothing becomes public here
 * that is not already public there.
 */
final class HealthcareDiscoveryService
{
    public const array CATEGORIES = ['professionals', 'organizations', 'specialties', 'services', 'tests', 'packages'];

    public function __construct(
        private VerifiedProfessionalQuery $professionals,
        private HealthcareOrganizationQuery $organizations,
        private HealthcarePackageQuery $packages,
    ) {}

    /**
     * One list across all six categories, or one of them.
     *
     * @return LengthAwarePaginator<int, stdClass>
     */
    public function search(?string $term, ?string $category, bool $descending, int $perPage): LengthAwarePaginator
    {
        $cards = $this->cards($category ?? self::CATEGORIES[0]);
        foreach ($category === null ? array_slice(self::CATEGORIES, 1) : [] as $other) {
            $cards->unionAll($this->cards($other));
        }

        $query = DB::query()->fromSub($cards, 'cards');
        $pattern = SearchTerm::pattern($term);
        if ($pattern !== null) {
            $query->where(fn ($q) => $q->whereRaw("lower(title) like ? escape '!'", [$pattern])
                ->orWhereRaw("lower(description) like ? escape '!'", [$pattern]));
        }

        return $query->orderBy('title', $descending ? 'desc' : 'asc')->orderBy('category')->orderBy('id')->paginate($perPage);
    }

    /**
     * @return EloquentBuilder<Professional>
     */
    public function professionals(): EloquentBuilder
    {
        return $this->professionals->published()->with('specialties');
    }

    /**
     * @return EloquentBuilder<HealthcareOrganization>
     */
    public function organizations(): EloquentBuilder
    {
        return $this->organizations->published()->select('healthcare_organizations.*')
            ->join('organizations', 'organizations.id', '=', 'healthcare_organizations.organization_id')
            ->with(['organization', 'facilities' => fn ($q) => $q->where('status', 'active')->orderBy('name')]);
    }

    /**
     * @return EloquentBuilder<Specialty>
     */
    public function specialties(): EloquentBuilder
    {
        return Specialty::query()->where('status', 'active');
    }

    /**
     * @return EloquentBuilder<HealthcareService>
     */
    public function services(): EloquentBuilder
    {
        return HealthcareService::query()->where('status', 'active');
    }

    /**
     * @return EloquentBuilder<DiagnosticTest>
     */
    public function tests(): EloquentBuilder
    {
        return DiagnosticTest::query()->where('status', 'active');
    }

    /**
     * @return EloquentBuilder<HealthcarePackage>
     */
    public function packages(): EloquentBuilder
    {
        return $this->packages->published()->with(HealthcarePackageQuery::DETAILS);
    }

    /** The same six columns for every category. Column names are fixed here, never taken from the request. */
    private function cards(string $category): Builder
    {
        [$query, $type, $slug, $title, $description] = match ($category) {
            'professionals' => [$this->professionals->published(), 'profession_code', 'slug', 'public_name', 'null'],
            'organizations' => [$this->organizations(), 'healthcare_organizations.organization_type', 'organizations.slug', 'organizations.name', 'null'],
            'specialties' => [$this->specialties(), 'null', 'slug', 'name', 'null'],
            'tests' => [$this->tests(), 'null', 'slug', 'name', 'null'],
            'packages' => [$this->packages->published(), 'null', 'slug', 'name', 'null'],
            default => [$this->services(), 'null', 'slug', 'name', 'description'],
        };
        $id = $category === 'organizations' ? 'healthcare_organizations.id' : 'id';

        return $query->toBase()->select([])->selectRaw(
            "{$id} as id, cast(? as varchar(32)) as category, cast({$type} as varchar(64)) as type, {$slug} as slug, {$title} as title, cast({$description} as text) as description",
            [$category],
        );
    }
}
