<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Resources;

use App\Modules\Platform\Authentication\Models\Device;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Device
 */
final class DeviceResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Device $device */
        $device = $this->resource;

        return [
            'id' => $device->id,
            'label' => $device->label,
            'trustStatus' => $device->trustStatus()->value,
            'firstSeenAt' => $device->created_at?->toIso8601ZuluString(),
            'lastSeenAt' => $device->last_seen_at->toIso8601ZuluString(),
        ];
    }
}
