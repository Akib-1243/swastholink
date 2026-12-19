<?php

declare(strict_types=1);

namespace App\Modules\Finance\Insurance\Resources;

use App\Modules\Finance\Insurance\Models\Insurer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A insurer as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin Insurer
 */
final class InsurerResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Insurer $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'organizationId' => $record->organization_id,
            'insurerCode' => $record->insurer_code,
            'status' => $record->status->value,
            'claimsPhoneE164' => $record->claims_phone_e164,
            'websiteUrl' => $record->website_url,
            'cashlessSupported' => $record->cashless_supported,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
