<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\ConnectionManagement\Resources;

use App\Modules\Interoperability\ConnectionManagement\Models\IntegrationConnection;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin IntegrationConnection
 */
final class IntegrationConnectionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var IntegrationConnection $connection */
        $connection = $this->resource;

        return [
            'id' => $connection->id,
            'workspaceId' => $connection->workspace_id,
            'externalSystem' => ['id' => $connection->external_system_id, 'name' => $connection->system?->name],
            'allowedDirection' => $connection->allowed_direction,
            'status' => $connection->status->value,
            'activatedAt' => $connection->activated_at?->toIso8601ZuluString(),
            'revokedAt' => $connection->revoked_at?->toIso8601ZuluString(),
        ];
    }
}
