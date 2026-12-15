<?php

declare(strict_types=1);

namespace App\Modules\Privacy\RecordSharing\Resources;

use App\Modules\Privacy\ConsentManagement\Resources\ConsentResource;
use App\Modules\Privacy\RecordSharing\Models\ShareLink;
use App\Modules\Privacy\RecordSharing\Models\ShareLinkRecord;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * For the patient. The token cannot be shown again.
 *
 * @mixin ShareLink
 */
final class ShareLinkResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ShareLink $share */
        $share = $this->resource;

        return [
            'id' => $share->id,
            'consentId' => $share->consent_id,
            'recipient' => $share->consent === null ? null : ConsentResource::recipient($share->consent),
            'status' => $share->currentStatus()->value,
            'recordIds' => $share->records->map(fn (ShareLinkRecord $record): string => $record->record_id)->values()->all(),
            'createdAt' => $share->created_at?->toIso8601ZuluString(),
            'expiresAt' => $share->expires_at->toIso8601ZuluString(),
            'revokedAt' => $share->revoked_at?->toIso8601ZuluString(),
        ];
    }
}
