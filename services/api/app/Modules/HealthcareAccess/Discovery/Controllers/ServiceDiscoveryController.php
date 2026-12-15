<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Discovery\Controllers;

use App\Modules\HealthcareAccess\Discovery\Requests\DiscoveryRequest;
use App\Modules\HealthcareAccess\Discovery\Resources\PublicPackageResource;
use App\Modules\HealthcareAccess\Discovery\Resources\ServiceDiscoveryResource;
use App\Modules\HealthcareAccess\Discovery\Services\HealthcareDiscoveryService;
use App\Shared\Http\Page;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** The public side of what is on offer: specialties, services, tests and packages. */
final class ServiceDiscoveryController
{
    public function __construct(private HealthcareDiscoveryService $discovery) {}

    public function specialties(DiscoveryRequest $request): JsonResponse
    {
        return $this->list($request, $this->discovery->specialties());
    }

    public function specialty(Request $request, string $slug): JsonResponse
    {
        return $this->entry($request, $this->discovery->specialties(), $slug);
    }

    public function services(DiscoveryRequest $request): JsonResponse
    {
        return $this->list($request, $this->discovery->services());
    }

    public function service(Request $request, string $slug): JsonResponse
    {
        return $this->entry($request, $this->discovery->services(), $slug);
    }

    public function tests(DiscoveryRequest $request): JsonResponse
    {
        return $this->list($request, $this->discovery->tests());
    }

    public function test(Request $request, string $slug): JsonResponse
    {
        return $this->entry($request, $this->discovery->tests(), $slug);
    }

    public function packages(DiscoveryRequest $request): JsonResponse
    {
        return $this->list($request, $this->discovery->packages(), PublicPackageResource::class);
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
