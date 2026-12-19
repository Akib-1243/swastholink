<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\InstitutionalManagement\Resources;

use App\Modules\HealthcareOperations\InstitutionalManagement\Models\InstitutionalProfile;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A institutional profile as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin InstitutionalProfile
 */
final class InstitutionalProfileResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var InstitutionalProfile $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'organizationId' => $record->organization_id,
            'institutionCode' => $record->institution_code,
            'ownership' => $record->ownership,
            'licensedBeds' => $record->licensed_beds,
            'emergencyAvailable' => $record->emergency_available,
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
