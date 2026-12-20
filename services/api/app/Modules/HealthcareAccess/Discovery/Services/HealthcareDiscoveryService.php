<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Discovery\Services;

use App\Modules\Diagnostics\TestCatalog\Models\DiagnosticTest;
use App\Modules\Diagnostics\TestCatalog\Models\TestOffering;
use App\Modules\Diagnostics\TestCatalog\Queries\TestOfferingQuery;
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
use Illuminate\Support\Carbon;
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
        private TestOfferingQuery $testOfferings,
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
        // The earliest bookable time is the sooner of an open one-off time and an open slot.
        $oneOff = $this->freeTimes()->whereColumn('schedules.professional_id', 'professionals.id')->selectRaw('min(schedules.starts_at)');
        $slot = $this->openSlots()->whereColumn('schedule_slots.professional_id', 'professionals.id')->selectRaw('min(schedule_slots.starts_at)');

        return $this->professionals->published()->with('specialties')
            ->select('professionals.*')
            ->selectRaw($this->earliestOf($oneOff, $slot).' as next_available_at', $this->earliestBindings($oneOff, $slot))
            // Only a published asset has a public URL, so the version is null otherwise.
            ->addSelect(['photo_version' => $this->publishedVersion('professionals.photo_media_id')]);
    }

    /**
     * Future times a patient could still book: open, and not taken by an appointment that stands.
     * Only the start time is ever made public, never the workspace or the patient.
     */
    public function freeTimes(): Builder
    {
        return DB::table('schedules')
            ->where('schedules.available', true)
            ->where('schedules.is_plan', false)
            ->where('schedules.starts_at', '>', now())
            ->whereNotExists(fn (Builder $taken) => $taken->selectRaw('1')->from('appointments')
                ->whereColumn('appointments.schedule_id', 'schedules.id')
                ->where('appointments.status', '!=', 'cancelled'));
    }

    /**
     * Future generated slots a patient could still book: an active plan, an open slot, and room left.
     */
    public function openSlots(): Builder
    {
        return DB::table('schedule_slots')
            ->join('schedules as slot_plans', 'slot_plans.id', '=', 'schedule_slots.schedule_id')
            ->where('slot_plans.plan_status', 'active')
            ->where('schedule_slots.status', 'open')
            ->whereColumn('schedule_slots.booked_count', '<', 'schedule_slots.capacity')
            ->where('schedule_slots.starts_at', '>', now());
    }

    /** The version of the published media asset a column points at, or null. */
    private function publishedVersion(string $column): Builder
    {
        return DB::table('media_assets')->whereColumn('media_assets.id', $column)
            ->where('media_assets.publication_status', 'published')
            ->selectRaw('media_assets.version')->limit(1);
    }

    /**
     * The sooner of two nullable scalar subqueries, written so SQLite and Postgres agree.
     * Pass earliestBindings() with it: the first subquery appears three times, the second twice.
     */
    private function earliestOf(Builder $first, Builder $second): string
    {
        [$a, $b] = ['('.$first->toSql().')', '('.$second->toSql().')'];

        return "case when $a is null or $b < $a then $b else $a end";
    }

    /**
     * The bindings for earliestOf(), in the order its expression uses them.
     *
     * @return list<mixed>
     */
    private function earliestBindings(Builder $first, Builder $second): array
    {
        [$a, $b] = [$first->getBindings(), $second->getBindings()];

        return [...$a, ...$b, ...$a, ...$b, ...$a];
    }

    /**
     * Booking plans a patient can use today: active, and at an active place or with no place at all.
     * Only the place, the visit mode and the fee are ever made public.
     */
    public function activePlans(): Builder
    {
        return DB::table('schedules')
            ->leftJoin('healthcare_facilities as plan_places', 'plan_places.id', '=', 'schedules.facility_id')
            ->where('schedules.is_plan', true)
            ->where('schedules.plan_status', 'active')
            ->where(fn (Builder $place) => $place->whereNull('schedules.facility_id')->orWhere('plan_places.status', 'active'));
    }

    /**
     * Keeps professionals who have an active plan matching the visitor's filters.
     *
     * @param  EloquentBuilder<Professional>  $query
     * @param  array{visitMode?: ?string, feeMaxMinor?: ?int, district?: ?string}  $filters
     * @return EloquentBuilder<Professional>
     */
    public function withPlan(EloquentBuilder $query, array $filters): EloquentBuilder
    {
        $filters = array_filter($filters, fn (mixed $value): bool => $value !== null);
        if ($filters === []) {
            return $query;
        }

        return $query->whereExists($this->activePlans()->selectRaw('1')
            ->whereColumn('schedules.professional_id', 'professionals.id')
            ->when($filters['visitMode'] ?? null, fn (Builder $q, string $mode) => $q->where('schedules.visit_mode', $mode))
            ->when($filters['feeMaxMinor'] ?? null, fn (Builder $q, int $fee) => $q->whereNotNull('schedules.fee_minor')->where('schedules.fee_minor', '<=', $fee))
            ->when($filters['district'] ?? null, fn (Builder $q, string $district) => $q->whereRaw('lower(plan_places.district) = lower(?)', [$district])));
    }

    /**
     * Where and how each professional sees patients, cheapest first, keyed by professional.
     *
     * @param  list<string>  $professionalIds
     * @return array<string, list<array{place: ?array{name: string, address: ?string, city: ?string, district: ?string}, visitMode: string, feeMinor: ?int, currency: string}>>
     */
    public function practicesOf(array $professionalIds): array
    {
        if ($professionalIds === []) {
            return [];
        }

        $rows = $this->activePlans()->whereIn('schedules.professional_id', $professionalIds)
            ->select('schedules.professional_id', 'schedules.visit_mode', 'schedules.fee_minor', 'schedules.currency',
                'plan_places.name as place_name', 'plan_places.address as place_address', 'plan_places.city as place_city', 'plan_places.district as place_district')
            ->addSelect(['follow_up_minor' => DB::table('consultation_fees')->whereColumn('consultation_fees.schedule_id', 'schedules.id')
                ->where('consultation_fees.visit_type', 'follow_up')->where('consultation_fees.effective_from', '<=', now())
                ->where(fn ($open) => $open->whereNull('consultation_fees.effective_until')->orWhere('consultation_fees.effective_until', '>', now()))
                ->orderByDesc('consultation_fees.effective_from')->limit(1)->select('consultation_fees.amount_minor')])
            ->orderByRaw('schedules.fee_minor is null')->orderBy('schedules.fee_minor')->orderBy('plan_places.name')->orderBy('schedules.id')
            ->get();

        $practices = [];
        foreach ($rows as $row) {
            $practices[(string) $row->professional_id][] = [
                'place' => $row->place_name === null ? null : [
                    'name' => (string) $row->place_name, 'address' => $row->place_address, 'city' => $row->place_city, 'district' => $row->place_district,
                ],
                'visitMode' => (string) $row->visit_mode,
                'feeMinor' => $row->fee_minor === null ? null : (int) $row->fee_minor,
                'followUpFeeMinor' => $row->follow_up_minor === null ? null : (int) $row->follow_up_minor,
                'currency' => (string) $row->currency,
            ];
        }

        return $practices;
    }

    /**
     * Keeps professionals with a free time before the end of today (Dhaka) or within seven days.
     *
     * @param  EloquentBuilder<Professional>  $query
     * @return EloquentBuilder<Professional>
     */
    public function availableWithin(EloquentBuilder $query, string $window): EloquentBuilder
    {
        $until = $window === 'today' ? now('Asia/Dhaka')->endOfDay()->utc() : now()->addDays(7);

        return $query->where(fn (EloquentBuilder $free) => $free
            ->whereExists($this->freeTimes()->selectRaw('1')
                ->whereColumn('schedules.professional_id', 'professionals.id')
                ->where('schedules.starts_at', '<=', $until))
            ->orWhereExists($this->openSlots()->selectRaw('1')
                ->whereColumn('schedule_slots.professional_id', 'professionals.id')
                ->where('schedule_slots.starts_at', '<=', $until)));
    }

    /**
     * The next free times of one professional, up to two weeks ahead.
     *
     * @return list<string>
     */
    public function upcomingFreeTimes(string $professionalId, int $limit = 12): array
    {
        $until = now()->addDays(14);
        $oneOff = $this->freeTimes()->where('schedules.professional_id', $professionalId)
            ->where('schedules.starts_at', '<', $until)->orderBy('schedules.starts_at')->limit($limit)->pluck('schedules.starts_at');
        $slots = $this->openSlots()->where('schedule_slots.professional_id', $professionalId)
            ->where('schedule_slots.starts_at', '<', $until)->orderBy('schedule_slots.starts_at')->limit($limit)->pluck('schedule_slots.starts_at');

        return $oneOff->merge($slots)
            ->map(fn (mixed $startsAt): string => Carbon::parse((string) $startsAt)->utc()->toIso8601ZuluString())
            ->unique()->sort()->take($limit)->values()->all();
    }

    /**
     * @return EloquentBuilder<HealthcareOrganization>
     */
    public function organizations(): EloquentBuilder
    {
        return $this->organizations->published()->select('healthcare_organizations.*')
            ->join('organizations', 'organizations.id', '=', 'healthcare_organizations.organization_id')
            // Only a published picture has a public URL, so the version is null otherwise.
            ->addSelect(['logo_version' => $this->publishedVersion('healthcare_organizations.logo_media_id')])
            ->addSelect(['cover_version' => $this->publishedVersion('healthcare_organizations.cover_media_id')])
            // An active institutional profile is where an organization declares an emergency department.
            ->addSelect(['emergency_flag' => DB::table('institutional_profiles')
                ->whereColumn('institutional_profiles.organization_id', 'healthcare_organizations.organization_id')
                ->where('institutional_profiles.status', 'active')->where('institutional_profiles.emergency_available', true)
                ->selectRaw('1')->limit(1)])
            ->with(['organization', 'facilities' => fn ($q) => $q->where('status', 'active')->orderBy('name')]);
    }

    /**
     * Keeps organizations with an emergency department.
     *
     * @param  EloquentBuilder<HealthcareOrganization>  $query
     * @return EloquentBuilder<HealthcareOrganization>
     */
    public function withEmergency(EloquentBuilder $query): EloquentBuilder
    {
        return $query->whereExists(fn (Builder $profile) => $profile->selectRaw('1')->from('institutional_profiles')
            ->whereColumn('institutional_profiles.organization_id', 'healthcare_organizations.organization_id')
            ->where('institutional_profiles.status', 'active')->where('institutional_profiles.emergency_available', true));
    }

    /**
     * Keeps organizations with an active place open at this moment in Dhaka.
     *
     * @param  EloquentBuilder<HealthcareOrganization>  $query
     * @return EloquentBuilder<HealthcareOrganization>
     */
    public function openNow(EloquentBuilder $query): EloquentBuilder
    {
        $now = now('Asia/Dhaka');
        [$day, $time] = [$now->dayOfWeek, $now->format('H:i')];
        $window = DB::getDriverName() === 'pgsql'
            ? "exists (select 1 from jsonb_array_elements(coalesce(healthcare_facilities.opening_hours, '[]'::jsonb)) as hours(window_entry)
                where (window_entry->>'weekday')::int = ? and window_entry->>'opens' <= ? and window_entry->>'closes' > ?)"
            : "exists (select 1 from json_each(coalesce(healthcare_facilities.opening_hours, '[]')) as hours
                where json_extract(hours.value, '$.weekday') = ? and json_extract(hours.value, '$.opens') <= ? and json_extract(hours.value, '$.closes') > ?)";

        return $query->whereHas('facilities', fn (EloquentBuilder $place) => $place->where('status', 'active')
            ->where(fn (EloquentBuilder $open) => $open->where('open_24_hours', true)->orWhereRaw($window, [$day, $time, $time])));
    }

    /**
     * Orders organizations by their closest active place to a point, places without a location last.
     * A flat-earth distance is accurate enough to rank places within Bangladesh.
     *
     * @param  EloquentBuilder<HealthcareOrganization>  $query
     * @return EloquentBuilder<HealthcareOrganization>
     */
    public function nearest(EloquentBuilder $query, float $latitude, float $longitude): EloquentBuilder
    {
        $scale = cos(deg2rad($latitude));
        $closest = '(select min((near.latitude - ?) * (near.latitude - ?) + ((near.longitude - ?) * ?) * ((near.longitude - ?) * ?))
            from healthcare_facilities as near where near.healthcare_organization_id = healthcare_organizations.id
            and near.status = ? and near.latitude is not null and near.longitude is not null)';

        return $query->orderByRaw("coalesce($closest, 100000) asc", [$latitude, $latitude, $longitude, $scale, $longitude, $scale, 'active']);
    }

    /**
     * Active department names of each organization, keyed by organization.
     *
     * @param  list<string>  $organizationIds  ids of the `organizations` rows
     * @return array<string, list<string>>
     */
    public function departmentsOf(array $organizationIds): array
    {
        if ($organizationIds === []) {
            return [];
        }

        return DB::table('departments')->whereIn('organization_id', $organizationIds)->where('status', 'active')
            ->orderBy('name')->get(['organization_id', 'name'])
            ->groupBy('organization_id')->map(fn ($rows): array => $rows->pluck('name')->map(fn (mixed $name): string => (string) $name)->values()->all())
            ->all();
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
     * Keeps tests of one kind: imaging, or a specimen such as blood or urine.
     *
     * @param  EloquentBuilder<DiagnosticTest>  $query
     * @return EloquentBuilder<DiagnosticTest>
     */
    public function testsOfKind(EloquentBuilder $query, string $kind): EloquentBuilder
    {
        return $kind === 'imaging'
            ? $query->where('is_imaging', true)
            : $query->where(fn (EloquentBuilder $q) => $q->whereNull('is_imaging')->orWhere('is_imaging', false))->whereRaw('lower(specimen_type) = ?', [$kind]);
    }

    /**
     * Keeps tests that some reviewed provider offers with home collection.
     *
     * @param  EloquentBuilder<DiagnosticTest>  $query
     * @return EloquentBuilder<DiagnosticTest>
     */
    public function testsCollectedAtHome(EloquentBuilder $query): EloquentBuilder
    {
        return $query->whereIn('test_catalog.id', $this->testOfferings->published()->where('home_collection', true)->select('test_id'));
    }

    /**
     * Who offers each test, cheapest first, keyed by test.
     *
     * @param  list<string>  $testIds
     * @return array<string, list<array<string, mixed>>>
     */
    public function testOfferingsOf(array $testIds): array
    {
        if ($testIds === []) {
            return [];
        }
        $offerings = $this->testOfferings->published()->whereIn('test_id', $testIds)
            ->with(['facility', 'workspace.organization.healthcareOrganization'])->get();

        return $offerings->map(fn (TestOffering $offering): array => [
            'testId' => $offering->test_id,
            'provider' => [
                'name' => $offering->workspace?->organization?->name,
                'type' => $offering->workspace?->organization?->healthcareOrganization?->organization_type,
                'slug' => $offering->workspace?->organization?->slug,
            ],
            'place' => $offering->facility === null ? null : [
                'name' => $offering->facility->name, 'address' => $offering->facility->address,
                'city' => $offering->facility->city, 'district' => $offering->facility->district,
            ],
            'price' => $offering->currentPrice()?->jsonSerialize(),
            'turnaroundHours' => $offering->turnaround_hours,
            'preparation' => $offering->preparation_text,
            'homeCollection' => $offering->home_collection,
        ])->sortBy(fn (array $offering): array => [$offering['price'] === null ? 1 : 0, $offering['price'] === null ? 0 : (float) $offering['price']['amount']])
            ->groupBy('testId')->map(fn ($rows): array => $rows->map(fn (array $row): array => array_diff_key($row, ['testId' => true]))->values()->all())
            ->all();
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
