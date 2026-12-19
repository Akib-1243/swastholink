<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Consultations\Models;

use App\Modules\CareDelivery\CareEpisodes\Models\CareRecord;
use App\Modules\CareDelivery\Consultations\Enums\ConsultationModality;
use App\Modules\CareDelivery\Consultations\Enums\ConsultationStatus;
use App\Modules\Clinical\Encounters\Models\Encounter;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * The talk between a doctor and a patient. Its medical content is the encounter, so the encounter's consent applies.
 *
 * @property string|null $appointment_id
 * @property string $encounter_id
 * @property ConsultationModality $modality
 * @property ConsultationStatus $status
 * @property-read Encounter $encounter
 */
final class Consultation extends CareRecord
{
    protected $fillable = ['appointment_id', 'encounter_id', 'modality', 'status', 'started_at', 'follow_up_on'];

    protected $attributes = ['status' => 'in_progress', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['modality' => ConsultationModality::class, 'status' => ConsultationStatus::class, 'started_at' => 'datetime', 'follow_up_on' => 'date'];
    }

    /**
     * @return BelongsTo<Encounter, $this>
     */
    public function encounter(): BelongsTo
    {
        return $this->belongsTo(Encounter::class, 'encounter_id');
    }

    public function record(): PatientRecord
    {
        return $this->encounter->record ?? throw new \LogicException('An encounter always has a record.');
    }

    public function patientId(): string
    {
        return $this->record()->patient_id;
    }

    public function workspaceId(): string
    {
        return $this->record()->workspace_id;
    }
}
