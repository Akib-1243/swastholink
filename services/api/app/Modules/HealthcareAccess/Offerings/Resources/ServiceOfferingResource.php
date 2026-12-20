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
            // Set by platform reviewers; while true the listing is hidden whatever its own status.
            'platformSuspended' => $offering->platform_suspended_at !== null,
            'version' => $offering->version,
            'serviceId' => $offering->service_id,
            'workspaceId' => $offering->workspace_id,
            'status' => $offering->status,
            'name' => $offering->service?->name,
            'description' => $offering->description ?? $offering->service?->description,
            'facilityId' => $offering->facility_id,
            'professionalId' => $offering->professional_id,
            'priceMinor' => $offering->price_minor,
            'currency' => $offering->currency,
            'durationMinutes' => $offering->duration_minutes,
            'delivery' => $offering->delivery,
            'publicationStatus' => $offering->publication_status,
        ];
    }
}
