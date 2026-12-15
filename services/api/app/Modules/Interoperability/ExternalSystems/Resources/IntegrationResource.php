<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\ExternalSystems\Resources;

use App\Modules\Interoperability\DataExchange\Models\ExternalPatientMapping;
use App\Modules\Interoperability\ExternalSystems\Models\ExternalSystem;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin ExternalSystem
 */
final class IntegrationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ExternalSystem $system */
        $system = $this->resource;

        return [
            'id' => $system->id,
            'workspaceId' => $system->workspace_id,
            'name' => $system->name,
            'systemKey' => $system->system_key,
            'adapterType' => $system->adapter_type,
            'patientIdentifierSystem' => $system->patientIdentifierSystem(),
            'status' => $system->status->value,
            'patientMappings' => $system->patientMappings->map(fn (ExternalPatientMapping $mapping): array => [
                'externalPatientKey' => $mapping->external_patient_key,
                'patientId' => $mapping->patient_id,
                'status' => $mapping->status,
            ])->values()->all(),
            'version' => $system->version,
        ];
    }
}
