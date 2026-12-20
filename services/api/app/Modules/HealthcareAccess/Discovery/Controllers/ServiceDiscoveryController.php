<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Discovery\Controllers;

use App\Modules\Diagnostics\TestCatalog\Models\DiagnosticTest;
use App\Modules\HealthcareAccess\Discovery\Requests\DiscoveryRequest;
use App\Modules\HealthcareAccess\Discovery\Resources\PublicPackageResource;
use App\Modules\HealthcareAccess\Discovery\Resources\PublicServiceResource;
use App\Modules\HealthcareAccess\Discovery\Resources\PublicTestResource;
use App\Modules\HealthcareAccess\Discovery\Resources\ServiceDiscoveryResource;
use App\Modules\HealthcareAccess\Discovery\Services\HealthcareDiscoveryService;
use App\Modules\HealthcareAccess\Offerings\Queries\OfferingQuery;
use App\Modules\HealthcareAccess\ServiceCatalog\Models\HealthcareService;
use App\Shared\Http\Page;
use App\Shared\Support\SearchTerm;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** The public side of what is on offer: specialties, services, tests and packages. */
final class ServiceDiscoveryController
{
    public function __construct(private HealthcareDiscoveryService $discovery, private OfferingQuery $offerings) {}

    /** Searches names and common problems; ordered as the catalogue sets it unless the visitor sorts. */
    public function specialties(DiscoveryRequest $request): JsonResponse
    {
        $entries = $this->discovery->specialties()->with('parent');
        SearchTerm::apply($entries, ['name', 'search_terms'], $request->text('q'));
        if ($request->text('sort') === null) {
            $entries->orderByRaw('position is null')->orderBy('position');
        }
        $entries->orderBy('name', $request->descending() ? 'desc' : 'asc')->orderBy('id');

        return Page::response($request, $entries->paginate(Page::size($request)), ServiceDiscoveryResource::class);
    }

    public function specialty(Request $request, string $slug): JsonResponse
    {
        return $this->entry($request, $this->discovery->specialties()->with('parent'), $slug);
    }

    public function services(DiscoveryRequest $request): JsonResponse
    {
        $query = $this->discovery->services()
            ->when($request->text('delivery'), fn ($q, $delivery) => $q->whereIn('service_catalog.id', $this->offerings->serviceIdsDelivered($delivery)));
        $page = $request->searchAndSort($query, 'name')->paginate(Page::size($request));
        $this->describeServices($page->getCollection()->all());

        return Page::response($request, $page, PublicServiceResource::class);
    }

    public function service(Request $request, string $slug): JsonResponse
    {
        $service = $this->discovery->services()->where('slug', $slug)->firstOrFail();
        $this->describeServices([$service]);

        return response()->json((new PublicServiceResource($service))->resolve($request));
    }

    /**
     * @param  list<HealthcareService>  $services
     */
    private function describeServices(array $services): void
    {
        $offerings = $this->offerings->publicDetailsOf(array_map(fn (HealthcareService $service): string => $service->id, $services));
        foreach ($services as $service) {
            $service->setAttribute('public_offerings', $offerings[$service->id] ?? []);
        }
    }

    public function tests(DiscoveryRequest $request): JsonResponse
    {
        $query = $this->discovery->tests();
        $query = $request->text('kind') === null ? $query : $this->discovery->testsOfKind($query, $request->text('kind'));
        $query = $request->flag('homeCollection') ? $this->discovery->testsCollectedAtHome($query) : $query;
        $page = $request->searchAndSort($query, 'name')->paginate(Page::size($request));
        $this->describeTests($page->getCollection()->all());

        return Page::response($request, $page, PublicTestResource::class);
    }

    public function test(Request $request, string $slug): JsonResponse
    {
        $test = $this->discovery->tests()->where('slug', $slug)->firstOrFail();
        $this->describeTests([$test]);

        return response()->json((new PublicTestResource($test))->resolve($request));
    }

    /**
     * @param  list<DiagnosticTest>  $tests
     */
    private function describeTests(array $tests): void
    {
        $offerings = $this->discovery->testOfferingsOf(array_map(fn (DiagnosticTest $test): string => $test->id, $tests));
        foreach ($tests as $test) {
            $test->setAttribute('public_offerings', $offerings[$test->id] ?? []);
        }
    }

    public function packages(DiscoveryRequest $request): JsonResponse
    {
        $query = $this->discovery->packages()
            ->when($request->text('gender'), fn ($q, $gender) => $q->whereIn('gender_rule', ['any', $gender]))
            ->when($request->flag('homeCollection'), fn ($q) => $q->where('home_collection', true))
            ->when($request->validated('age'), fn ($q, $age) => $q
                ->where(fn ($min) => $min->whereNull('age_min_years')->orWhere('age_min_years', '<=', (int) $age))
                ->where(fn ($max) => $max->whereNull('age_max_years')->orWhere('age_max_years', '>=', (int) $age)));

        return $this->list($request, $query, PublicPackageResource::class);
    }

    public function package(Request $request, string $slug): JsonResponse
    {
        return $this->entry($request, $this->discovery->packages(), $slug, PublicPackageResource::class);
    }

    /**
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $entries
     * @param  class-string<JsonResource>  $resource
     */
    private function list(DiscoveryRequest $request, Builder $entries, string $resource = ServiceDiscoveryResource::class): JsonResponse
    {
        return Page::response($request, $request->searchAndSort($entries, 'name')->paginate(Page::size($request)), $resource);
    }

    /**
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $entries
     * @param  class-string<JsonResource>  $resource
     */
    private function entry(Request $request, Builder $entries, string $slug, string $resource = ServiceDiscoveryResource::class): JsonResponse
    {
        return response()->json((new $resource($entries->where('slug', $slug)->firstOrFail()))->resolve($request));
    }
}
