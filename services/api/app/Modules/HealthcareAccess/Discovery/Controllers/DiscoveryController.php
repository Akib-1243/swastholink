<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Discovery\Controllers;

use App\Modules\HealthcareAccess\Discovery\Requests\DiscoveryRequest;
use App\Modules\HealthcareAccess\Discovery\Resources\DiscoveryResultResource;
use App\Modules\HealthcareAccess\Discovery\Resources\PublicOrganizationResource;
use App\Modules\HealthcareAccess\Discovery\Resources\PublicProfessionalResource;
use App\Modules\HealthcareAccess\Discovery\Services\HealthcareDiscoveryService;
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

        $sorted = $request->text('sort') === 'soonest'
            ? $request->search($query, 'public_name')->orderByRaw('next_available_at asc nulls last')->orderBy('public_name')->orderBy('professionals.id')
            : $request->searchAndSort($query, 'public_name');

        return Page::response($request, $sorted->paginate(Page::size($request)), PublicProfessionalResource::class);
    }

    public function professional(Request $request, string $profession, string $slug): JsonResponse
    {
        $professional = $this->discovery->professionals()->where('profession_code', $profession)->where('slug', $slug)->firstOrFail();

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

        return Page::response($request, $request->searchAndSort($query, 'organizations.name')->paginate(Page::size($request)), PublicOrganizationResource::class);
    }

    public function organization(Request $request, string $organizationType, string $slug): JsonResponse
    {
        $organization = $this->discovery->organizations()->where('organization_type', $organizationType)->where('organizations.slug', $slug)->firstOrFail();

        return response()->json((new PublicOrganizationResource($organization))->resolve($request));
    }
}
