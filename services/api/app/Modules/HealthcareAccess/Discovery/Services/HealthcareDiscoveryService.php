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
