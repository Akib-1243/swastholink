<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Discovery\Controllers;

use App\Modules\HealthcareAccess\Discovery\Requests\DiscoveryRequest;
use App\Modules\HealthcareAccess\Discovery\Resources\DiscoveryResultResource;
use App\Modules\HealthcareAccess\Discovery\Resources\PublicOrganizationResource;
use App\Modules\HealthcareAccess\Discovery\Resources\PublicProfessionalResource;
use App\Modules\HealthcareAccess\Discovery\Services\HealthcareDiscoveryService;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Public search, and the people and organizations it finds. */
final class DiscoveryController
{
    public function __construct(private HealthcareDiscoveryService $discovery) {}

    public function search(DiscoveryRequest $request): JsonResponse
    {
        $results = $this->discovery->search($request->text('q'), $request->text('category'), $request->descending(), Page::size($request));

        return Page::response($request, $results, DiscoveryResultResource::class);
    }

    public function professionals(DiscoveryRequest $request): JsonResponse
    {
        $query = $this->discovery->professionals()
            ->when($request->text('profession'), fn ($q, $code) => $q->where('profession_code', $code))
            ->when($request->text('specialty'), fn ($q, $slug) => $q->whereHas('specialties', fn ($s) => $s->where('slug', $slug)));
        $query = $request->text('available') === null ? $query : $this->discovery->availableWithin($query, $request->text('available'));
        $query = $this->discovery->withPlan($query, [
            'visitMode' => $request->text('visitMode'), 'feeMaxMinor' => $request->feeMaxMinor(), 'district' => $request->text('district'),
        ])->when($request->text('gender'), fn ($q, $gender) => $q->where('professionals.public_gender', $gender));

        $sorted = $request->text('sort') === 'soonest'
            ? $request->search($query, 'public_name')->orderByRaw('next_available_at asc nulls last')->orderBy('public_name')->orderBy('professionals.id')
            : $request->searchAndSort($query, 'public_name');

        $page = $sorted->paginate(Page::size($request));
        $practices = $this->discovery->practicesOf($page->getCollection()->pluck('id')->map(fn (mixed $id): string => (string) $id)->all());
        $page->getCollection()->each(fn ($professional) => $professional->setAttribute('public_practices', $practices[$professional->id] ?? []));

        return Page::response($request, $page, PublicProfessionalResource::class);
    }

    public function professional(Request $request, string $profession, string $slug): JsonResponse
    {
        $professional = $this->discovery->professionals()->where('profession_code', $profession)->where('slug', $slug)->firstOrFail();
        $professional->setAttribute('public_practices', $this->discovery->practicesOf([$professional->id])[$professional->id] ?? []);

        return response()->json([
            ...(new PublicProfessionalResource($professional))->resolve($request),
            'availableTimes' => $this->discovery->upcomingFreeTimes($professional->id),
        ]);
    }

    public function organizations(DiscoveryRequest $request): JsonResponse
    {
        $query = $this->discovery->organizations()
            ->when($request->text('organizationType'), fn ($q, $type) => $q->where('organization_type', $type))
            ->when($request->text('district'), fn ($q, $district) => $q->whereHas('facilities', fn ($f) => $f
                ->where('status', 'active')->whereRaw('lower(district) = lower(?)', [$district])));
        $query = $request->flag('emergency') ? $this->discovery->withEmergency($query) : $query;
        $query = $request->flag('openNow') ? $this->discovery->openNow($query) : $query;
        $point = $request->point();
        $sorted = $request->text('sort') === 'nearest' && $point !== null
            ? $this->discovery->nearest($request->search($query, 'organizations.name'), ...$point)->orderBy('organizations.name')->orderBy('healthcare_organizations.id')
            : $request->searchAndSort($query, 'organizations.name');

        $page = $sorted->paginate(Page::size($request));
        $this->describeOrganizations($page->getCollection()->all(), $point);

        return Page::response($request, $page, PublicOrganizationResource::class);
    }

    public function organization(Request $request, string $organizationType, string $slug): JsonResponse
    {
        $organization = $this->discovery->organizations()->where('organization_type', $organizationType)->where('organizations.slug', $slug)->firstOrFail();
        $this->describeOrganizations([$organization], null);

        return response()->json((new PublicOrganizationResource($organization))->resolve($request));
    }

    /**
     * Adds what the public card shows besides the row itself: departments, and the visitor's point for distances.
     *
     * @param  list<HealthcareOrganization>  $organizations
     * @param  array{float, float}|null  $point
     */
    private function describeOrganizations(array $organizations, ?array $point): void
    {
        $departments = $this->discovery->departmentsOf(array_map(fn (HealthcareOrganization $organization): string => $organization->organization_id, $organizations));
        foreach ($organizations as $organization) {
            $organization->setAttribute('public_departments', $departments[$organization->organization_id] ?? []);
            $organization->setAttribute('visitor_point', $point);
        }
    }
}
