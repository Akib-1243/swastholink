<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property string $revocationHandle
 * @property string $deviceLabel
 * @property string|null $ipAddress
 * @property string $lastActiveAt
 * @property bool $isCurrent
 */
final class DeviceResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var array{revocationHandle: string, deviceLabel: string, ipAddress: string|null, lastActiveAt: string, isCurrent: bool} $device */
        $device = $this->resource;

        return [
            'revocationHandle' => $device['revocationHandle'],
            'deviceLabel' => $device['deviceLabel'],
            'ipAddress' => $device['ipAddress'],
            'lastActiveAt' => $device['lastActiveAt'],
            'isCurrent' => $device['isCurrent'],
        ];
    }
}
