<?php

declare(strict_types=1);

namespace App\Modules\Privacy\AccessGrants\Resources;

use App\Modules\Privacy\ConsentManagement\Models\Consent;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * One access grant, as the account page needs it.
 *
 * @mixin Consent
 */
final class AccessGrantResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Consent $grant */
        $grant = $this->resource;

        return [
            'id' => $grant->id,
            'version' => $grant->version,
            'patientId' => $grant->patient_id,
            'purpose' => $grant->purpose->value,
            'status' => $grant->currentStatus()->value,
            'validFrom' => $grant->valid_from?->toIso8601ZuluString(),
            'validUntil' => $grant->valid_until?->toIso8601ZuluString(),
            'revokedAt' => $grant->revoked_at?->toIso8601ZuluString(),
            'recipient' => [
                'kind' => $grant->recipient_workspace_id !== null ? 'workspace' : 'professional',
                'workspaceId' => $grant->recipient_workspace_id,
                'professionalId' => $grant->recipientUser?->professional?->id,
                'name' => $grant->recipientWorkspace?->name ?? $grant->recipientUser?->professional?->public_name,
            ],
            'scopes' => $grant->scopes->map(fn ($scope): array => [
                'recordKind' => $scope->record_kind,
                'recordId' => $scope->record_id,
                'action' => $scope->action,
            ])->values()->all(),
            'createdAt' => $grant->created_at?->toIso8601ZuluString(),
        ];
    }
}
