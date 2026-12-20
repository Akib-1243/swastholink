<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Offerings\Queries;

use App\Modules\HealthcareAccess\Offerings\Models\ServiceOffering;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Queries\ProviderWorkspaceQuery;
use App\Shared\ValueObjects\Money;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Facades\DB;

// API: SL-API-399, SL-API-400

/** The service offerings a visitor may see. */
final class OfferingQuery
{
    public function __construct(private ProviderWorkspaceQuery $providers) {}

    /**
     * Active, published, from a reviewed provider, at an active place if any, of an active service.
     * Checked against today's standing, so losing any of these hides the offering at once.
     *
     * @return Builder<ServiceOffering>
     */
    public function published(): Builder
    {
        return ServiceOffering::query()
            ->where('service_offerings.status', 'active')
            ->where('service_offerings.publication_status', 'published')
            ->whereNull('service_offerings.platform_suspended_at')
            ->whereIn('service_offerings.workspace_id', $this->providers->reviewed()->select('id'))
            ->where(fn (Builder $place) => $place->whereNull('service_offerings.facility_id')
                ->orWhereExists(fn ($f) => $f->selectRaw('1')->from('healthcare_facilities')
                    ->whereColumn('healthcare_facilities.id', 'service_offerings.facility_id')->where('healthcare_facilities.status', 'active')))
            ->whereExists(fn ($s) => $s->selectRaw('1')->from('service_catalog')
                ->whereColumn('service_catalog.id', 'service_offerings.service_id')->where('service_catalog.status', 'active'));
    }

    /**
     * Public facts about published offerings of some services, cheapest first, keyed by service.
     *
     * @param  list<string>  $serviceIds
     * @return array<string, list<array<string, mixed>>>
     */
    public function publicDetailsOf(array $serviceIds): array
    {
        if ($serviceIds === []) {
            return [];
        }
        $rows = $this->published()->whereIn('service_offerings.service_id', $serviceIds)
            ->join('workspaces', 'workspaces.id', '=', 'service_offerings.workspace_id')
            ->leftJoin('organizations', 'organizations.id', '=', 'workspaces.organization_id')
            ->leftJoin('healthcare_organizations', 'healthcare_organizations.organization_id', '=', 'organizations.id')
            ->leftJoin('healthcare_facilities as places', 'places.id', '=', 'service_offerings.facility_id')
            ->orderByRaw('service_offerings.price_minor is null')->orderBy('service_offerings.price_minor')->orderBy('service_offerings.id')
            ->get(['service_offerings.service_id', 'service_offerings.description', 'service_offerings.duration_minutes', 'service_offerings.delivery',
                'service_offerings.price_minor', 'service_offerings.currency', 'organizations.name as provider_name', 'organizations.slug as provider_slug',
                'healthcare_organizations.organization_type as provider_type', 'places.name as place_name', 'places.address as place_address',
                'places.city as place_city', 'places.district as place_district']);

        $offerings = [];
        foreach ($rows as $row) {
            $offerings[(string) $row->service_id][] = [
                'provider' => ['name' => $row->provider_name, 'type' => $row->provider_type, 'slug' => $row->provider_slug],
                'place' => $row->place_name === null ? null : [
                    'name' => (string) $row->place_name, 'address' => $row->place_address, 'city' => $row->place_city, 'district' => $row->place_district,
                ],
                'description' => $row->description,
                'durationMinutes' => $row->duration_minutes === null ? null : (int) $row->duration_minutes,
                'delivery' => $row->delivery,
                'price' => $row->price_minor === null || $row->currency === null ? null
                    : Money::fromMinor((int) $row->price_minor, (string) $row->currency)->jsonSerialize(),
            ];
        }

        return $offerings;
    }

    /** Ids of services some reviewed provider offers this way. */
    public function serviceIdsDelivered(string $delivery): QueryBuilder
    {
        return DB::query()->fromSub($this->published()->where('service_offerings.delivery', $delivery)->select('service_offerings.service_id'), 'delivered')
            ->select('service_id');
    }
}
