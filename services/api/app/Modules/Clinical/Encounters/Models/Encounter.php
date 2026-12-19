<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Encounters\Models;

use App\Modules\Clinical\Encounters\Enums\EncounterStatus;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use Illuminate\Support\Carbon;

/**
 * One visit. It starts at the time of its record and is complete once it has an end.
 *
 * @property string|null $appointment_id
 * @property string|null $facility_id
 * @property string $encounter_type
 * @property Carbon|null $ended_at
 */
final class Encounter extends ClinicalEntry
{
    public const array TYPES = ['outpatient', 'inpatient', 'emergency', 'teleconsultation', 'home_visit'];

    protected $table = 'encounters';

    protected $fillable = ['facility_id', 'encounter_type', 'ended_at', 'appointment_id', 'professional_id', 'department_id', 'started_at'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['ended_at' => 'datetime', 'started_at' => 'datetime', 'reason_text_encrypted' => 'encrypted'];
    }

    public static function kind(): ClinicalRecordKind
    {
        return ClinicalRecordKind::Encounter;
    }

    public function status(): EncounterStatus
    {
        return $this->ended_at === null ? EncounterStatus::InProgress : EncounterStatus::Completed;
    }
}
