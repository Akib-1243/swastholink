<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Patients\Resources;

use App\Modules\HealthcareNetwork\Patients\Models\PatientIdentifier;
use Illuminate\Http\Request;

/**
 * The identifier as the API shows it: masked to the last four digits. The full
 * value is returned only by a dedicated reveal action for an authorised caller.
 */
final class PatientIdentifierResource
{
    public function __construct(private PatientIdentifier $identifier) {}

    /**
     * @return array<string, mixed>
     */
    public function resolve(Request $request): array
    {
        return [
            'id' => $this->identifier->id,
            'patientId' => $this->identifier->patient_id,
            'type' => $this->identifier->identifier_type,
            'issuingCountry' => $this->identifier->issuing_country,
            'last4' => $this->identifier->value_last4,
            'status' => $this->identifier->status,
            'verifiedAt' => $this->identifier->verified_at?->toIso8601String(),
            'verificationMethod' => $this->identifier->verification_method,
            'retiredAt' => $this->identifier->retired_at?->toIso8601String(),
            'version' => $this->identifier->version,
        ];
    }
}
