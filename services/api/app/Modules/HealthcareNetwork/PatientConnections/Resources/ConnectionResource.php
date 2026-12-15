<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\PatientConnections\Resources;

use App\Modules\HealthcareNetwork\PatientConnections\Enums\ConnectionStatus;
use App\Modules\HealthcareNetwork\PatientConnections\Models\Connection;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Connection
 */
final class ConnectionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Connection $connection */
        $connection = $this->resource;
        $byPatient = $connection->requestedByPatient();
        // A provider who only knows an id must not learn the name until the patient agrees.
        $named = $connection->patient?->user_id === $request->user()?->getKey()
            || $connection->status === ConnectionStatus::Accepted
            || ($byPatient && $connection->status === ConnectionStatus::Requested);

        return [
            'id' => $connection->id,
            'patient' => ['id' => $connection->patient_id, 'displayName' => $named ? $connection->patient?->display_name : null],
            'provider' => [
                'kind' => $connection->professional_id === null ? 'workspace' : 'professional',
                'id' => $connection->professional_id ?? $connection->workspace_id,
                'name' => $connection->professional->public_name ?? $connection->workspace?->name,
            ],
            'requestedBy' => $byPatient ? 'patient' : 'provider',
            'status' => $connection->status->value,
            'requestedAt' => $connection->created_at?->toIso8601ZuluString(),
            'respondedAt' => $connection->responded_at?->toIso8601ZuluString(),
            'endedAt' => $connection->ended_at?->toIso8601ZuluString(),
        ];
    }
}
