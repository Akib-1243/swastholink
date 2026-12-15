<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Patients\Resources;

use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A connected provider sees only the name. The other details need the patient's consent.
 *
 * @mixin Patient
 */
final class PatientResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Patient $patient */
        $patient = $this->resource;
        $access = match (true) {
            $patient->user_id === $request->user()?->getKey() => 'self',
            $patient->consented > 0 => 'consented',
            default => 'connected',
        };

        return [
            'id' => $patient->id,
            'displayName' => $patient->display_name,
            'birthDate' => $access === 'connected' ? null : $patient->birth_date?->toDateString(),
            'administrativeGender' => $access === 'connected' ? null : $patient->administrative_gender,
            'access' => $access,
            'version' => $patient->version,
        ];
    }
}
