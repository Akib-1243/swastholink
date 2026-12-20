<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\PatientMatching\Resources;

use App\Modules\Interoperability\PatientMatching\Models\ExternalIdentifier;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * An external identifier mapping as the API returns it.
 *
 * @mixin ExternalIdentifier
 */
final class ExternalIdentifierResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ExternalIdentifier $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'connectionId' => $record->connection_id,
            'entityType' => $record->entity_type,
            'entityId' => $record->entity_id,
            'externalValue' => $record->external_value,
            'createdAt' => $record->created_at?->toIso8601ZuluString(),
        ];
    }
}
