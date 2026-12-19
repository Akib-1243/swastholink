<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\Responders\Resources;

use App\Modules\MedicalResponse\Responders\Models\Responder;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A responder as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin Responder
 */
final class ResponderResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Responder $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'membershipId' => $record->membership_id,
            'professionalId' => $record->professional_id,
            'responderType' => $record->responder_type,
            'certificationExpiresOn' => $record->certification_expires_on?->toDateString(),
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
