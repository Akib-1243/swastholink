<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Resources;

use App\Modules\Platform\Authorization\Models\TemporaryAccessGrant;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin TemporaryAccessGrant
 */
final class TemporaryAccessGrantResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var TemporaryAccessGrant $grant */
        $grant = $this->resource;

        return [
            'id' => $grant->id,
            'workspaceId' => $grant->workspace_id,
            'userId' => (string) $grant->user_id,
            'userName' => $grant->user?->name,
            'capabilityCode' => $grant->capability_code,
            'reasonCode' => $grant->reason_code,
            'status' => $grant->status()->value,
            'expiresAt' => $grant->expires_at->toIso8601ZuluString(),
            'createdAt' => $grant->created_at?->toIso8601ZuluString(),
        ];
    }
}
