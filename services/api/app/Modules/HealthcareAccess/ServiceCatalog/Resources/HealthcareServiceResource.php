<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\ServiceCatalog\Resources;

use App\Modules\HealthcareAccess\ServiceCatalog\Models\HealthcareService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin HealthcareService
 */
final class HealthcareServiceResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var HealthcareService $service */
        $service = $this->resource;

        return [
            'id' => $service->id,
            'code' => $service->code,
            'name' => $service->name,
            'slug' => $service->slug,
            'description' => $service->description,
            'iconKey' => $service->icon_key,
            'status' => $service->status,
            'version' => $service->version,
        ];
    }
}
