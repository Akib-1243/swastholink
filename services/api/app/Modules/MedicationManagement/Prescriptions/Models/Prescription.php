<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\Prescriptions\Models;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * `items` holds the lines a pharmacy can work with. An older prescription, or a short one, has only the two texts.
 *
 * @property string $medication
 * @property string $instructions
 * @property string|null $encounter_id
 * @property bool $cancelled
 * @property Carbon|null $valid_until
 * @property-read Collection<int, PrescriptionItem> $items
 */
final class Prescription extends ClinicalEntry
{
    protected $fillable = ['medication', 'instructions', 'cancelled', 'valid_until', 'encounter_id', 'cancel_reason_code'];

    protected $attributes = ['cancelled' => false];

    protected $casts = ['cancelled' => 'boolean', 'valid_until' => 'date'];

    protected $with = ['items'];

    public static function kind(): ClinicalRecordKind
    {
        return ClinicalRecordKind::Prescription;
    }

    /**
     * @return HasMany<PrescriptionItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(PrescriptionItem::class, 'prescription_id')->orderBy('position');
    }

    public function patientRecord(): PatientRecord
    {
        return $this->record ?? throw new \LogicException('A prescription always has a record.');
    }
}
