<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Offerings\Resources;

use App\Modules\HealthcareAccess\Offerings\Models\ServiceOffering;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin ServiceOffering
 */
final class ServiceOfferingResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ServiceOffering $offering */
        $offering = $this->resource;

        return [
            'id' => $offering->id,
            'version' => $offering->version,
            'serviceId' => $offering->service_id,
            'workspaceId' => $offering->workspace_id,
            'status' => $offering->status,
            'name' => $offering->service?->name,
            'description' => $offering->service?->description,
        ];
    }
}
