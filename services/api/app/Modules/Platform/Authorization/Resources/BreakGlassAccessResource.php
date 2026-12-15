<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Resources;

use App\Modules\Platform\Authorization\Models\BreakGlassAccess;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * The written justification is left out: it can describe a patient.
 *
 * @mixin BreakGlassAccess
 */
final class BreakGlassAccessResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var BreakGlassAccess $access */
        $access = $this->resource;

        return [
            'id' => $access->id,
            'workspaceId' => $access->workspace_id,
            'userId' => (string) $access->user_id,
            'userName' => $access->user?->name,
            'reasonCode' => $access->reason_code,
            'status' => $access->status()->value,
            'expiresAt' => $access->expires_at->toIso8601ZuluString(),
            'createdAt' => $access->created_at?->toIso8601ZuluString(),
        ];
    }
}
