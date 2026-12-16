<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\Prescriptions\Models;

use App\Modules\MedicationManagement\MedicationCatalog\Models\MedicationCatalog;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One medicine of a prescription. `medication_name` keeps what the doctor wrote.
 *
 * @property string $id
 * @property string $prescription_id
 * @property int $position
 * @property string|null $medication_id
 * @property string $medication_name
 * @property string|null $dose_quantity
 * @property string|null $dose_unit
 * @property string $dose_text
 * @property string|null $route_code
 * @property string $frequency_text
 * @property bool $as_needed
 * @property int|null $duration_days
 * @property string|null $quantity
 * @property string|null $quantity_unit
 * @property int $refills_allowed
 * @property bool $substitution_allowed
 * @property string|null $instructions
 * @property-read Prescription $prescription
 * @property-read MedicationCatalog|null $medication
 */
final class PrescriptionItem extends Model
{
    use HasUuids;

    protected $fillable = ['position', 'medication_id', 'medication_name', 'dose_quantity', 'dose_unit', 'dose_text', 'route_code', 'frequency_text', 'as_needed',
        'duration_days', 'quantity', 'quantity_unit', 'refills_allowed', 'substitution_allowed', 'instructions'];

    protected $attributes = ['as_needed' => false, 'refills_allowed' => 0, 'substitution_allowed' => false];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['position' => 'integer', 'as_needed' => 'boolean', 'duration_days' => 'integer', 'refills_allowed' => 'integer', 'substitution_allowed' => 'boolean'];
    }

    /**
     * @return BelongsTo<Prescription, $this>
     */
    public function prescription(): BelongsTo
    {
        return $this->belongsTo(Prescription::class, 'prescription_id');
    }

    /**
     * @return BelongsTo<MedicationCatalog, $this>
     */
    public function medication(): BelongsTo
    {
        return $this->belongsTo(MedicationCatalog::class, 'medication_id');
    }
}
