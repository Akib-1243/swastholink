<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\ExternalOrganizations\Resources;

use App\Modules\Interoperability\ExternalOrganizations\Models\ExternalOrganization;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A external organization as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin ExternalOrganization
 */
final class ExternalOrganizationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ExternalOrganization $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'externalSystemId' => $record->external_system_id,
            'organizationId' => $record->organization_id,
            'facilityId' => $record->facility_id,
            'externalKey' => $record->external_key,
            'externalName' => $record->external_name,
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
