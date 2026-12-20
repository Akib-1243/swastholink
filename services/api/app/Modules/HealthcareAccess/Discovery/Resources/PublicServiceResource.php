<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Discovery\Resources;

use App\Modules\HealthcareAccess\ServiceCatalog\Models\HealthcareService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A catalog service with what reviewed providers offer for it.
 *
 * @mixin HealthcareService
 */
final class PublicServiceResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var HealthcareService $service */
        $service = $this->resource;
        /** @var list<array{price: ?array{amount: string, currency: string}, delivery: ?string, durationMinutes: ?int}> $offerings */
        $offerings = $service->getAttribute('public_offerings') ?? [];
        $offered = collect($offerings);

        return [
            'id' => $service->id,
            'name' => $service->name,
            'slug' => $service->slug,
            'iconKey' => $service->icon_key,
            'description' => $service->description,
            // Offerings are cheapest first, so the first price is the lowest.
            'priceFrom' => $offered->pluck('price')->filter()->first(),
            'deliveries' => $offered->pluck('delivery')->filter()->unique()->sort()->values()->all(),
            'offerings' => $offerings,
        ];
    }
}
