<?php

declare(strict_types=1);

namespace App\Modules\Privacy\AccessGrants\Resources;

use App\Modules\Privacy\ConsentManagement\Models\Consent;
use App\Modules\Privacy\ConsentManagement\Models\ConsentScope;
use App\Modules\Privacy\ConsentManagement\Resources\ConsentResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Consent
 */
final class AccessGrantResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Consent $consent */
        $consent = $this->resource;

        return [
            'id' => $consent->id,
            'patientId' => $consent->patient_id,
            'recipient' => ConsentResource::recipient($consent),
            'purpose' => $consent->purpose->value,
            'status' => $consent->currentStatus()->value,
            'validFrom' => $consent->valid_from->toIso8601ZuluString(),
            'validUntil' => $consent->valid_until->toIso8601ZuluString(),
            'scopes' => $consent->scopes->map(fn (ConsentScope $scope): array => [
                'recordKind' => $scope->record_kind,
                'recordId' => $scope->record_id,
                'action' => $scope->action,
            ])->values()->all(),
        ];
    }
}
