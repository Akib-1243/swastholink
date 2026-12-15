<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalCredentials\Resources;

use App\Modules\HealthcareNetwork\ProfessionalCredentials\Models\ProfessionalCredential;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin ProfessionalCredential
 */
final class CredentialResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ProfessionalCredential $credential */
        $credential = $this->resource;

        return [
            'id' => $credential->id,
            'professionalId' => $credential->professional_id,
            'issuer' => $credential->issuer,
            'credentialType' => $credential->credential_type,
            'identifier' => $credential->identifier,
            'status' => $credential->status,
            'expiresOn' => $credential->expires_on?->toDateString(),
            'expired' => $credential->isExpired(),
            'createdAt' => $credential->created_at?->toIso8601ZuluString(),
        ];
    }
}
