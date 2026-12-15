<?php

declare(strict_types=1);

namespace App\Modules\Privacy\ConsentManagement\Resources;

use App\Modules\Privacy\ConsentManagement\Enums\ConsentStatus;
use App\Modules\Privacy\ConsentManagement\Models\Consent;
use App\Modules\Privacy\ConsentManagement\Models\ConsentEvent;
use App\Modules\Privacy\ConsentManagement\Models\ConsentScope;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Consent
 */
final class ConsentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Consent $consent */
        $consent = $this->resource;
        $status = $consent->currentStatus();
        // Once access is over, a provider no longer needs the name.
        $named = $consent->patient?->user_id === $request->user()?->getKey()
            || in_array($status, [ConsentStatus::Requested, ConsentStatus::Active], true);

        return [
            'id' => $consent->id,
            'patient' => ['id' => $consent->patient_id, 'displayName' => $named ? $consent->patient?->display_name : null],
            'recipient' => self::recipient($consent),
            'purpose' => $consent->purpose->value,
            'status' => $status->value,
            'validFrom' => $consent->valid_from->toIso8601ZuluString(),
            'validUntil' => $consent->valid_until->toIso8601ZuluString(),
            'revokedAt' => $consent->revoked_at?->toIso8601ZuluString(),
            'scopes' => $consent->scopes->map(fn (ConsentScope $scope): array => [
                'recordKind' => $scope->record_kind,
                'recordId' => $scope->record_id,
                'action' => $scope->action,
            ])->values()->all(),
            'history' => $this->whenLoaded('events', fn (): array => $consent->events->map(fn (ConsentEvent $event): array => [
                'status' => $event->event_type,
                'at' => $event->occurred_at->toIso8601ZuluString(),
            ])->values()->all()),
        ];
    }

    /**
     * @return array{kind: string, id: string|null, name: string|null}
     */
    public static function recipient(Consent $consent): array
    {
        $professional = $consent->recipientUser?->professional;

        return [
            'kind' => $consent->recipient_workspace_id === null ? 'professional' : 'workspace',
            'id' => $consent->recipient_workspace_id ?? $professional?->id,
            'name' => $consent->recipientWorkspace->name ?? $professional?->public_name,
        ];
    }
}
