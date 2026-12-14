<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Presents a single browser session row.
 *
 * @property string $revocationHandle
 * @property string $deviceLabel
 * @property string $lastActiveAt
 * @property bool $isCurrent
 */
final class SessionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var array{revocationHandle: string, deviceLabel: string, lastActiveAt: string, isCurrent: bool} $session */
        $session = $this->resource;

        return [
            'revocationHandle' => $session['revocationHandle'],
            'deviceLabel' => $session['deviceLabel'],
            'lastActiveAt' => $session['lastActiveAt'],
            'isCurrent' => $session['isCurrent'],
        ];
    }
}
