<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthMonitoring\Models;

use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\PersonalHealth\HealthMonitoring\Enums\MeasurementSource;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * One reading taken at home. It is not a clinical observation, and it never changes.
 *
 * @property string $id
 * @property string $patient_id
 * @property string $plan_id
 * @property string $metric_code
 * @property string $value_numeric
 * @property string|null $value_second
 * @property string $unit_code
 * @property Carbon $measured_at
 * @property string $recorded_by
 * @property MeasurementSource $source
 * @property string|null $device_label
 * @property-read Patient $patient
 */
final class HealthMeasurement extends Model
{
    use HasUuids;

    protected $fillable = ['patient_id', 'plan_id', 'metric_code', 'value_numeric', 'value_second', 'unit_code', 'measured_at', 'recorded_by', 'source', 'device_label'];

    protected $attributes = ['source' => 'manual'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['measured_at' => 'datetime', 'source' => MeasurementSource::class];
    }

    /**
     * @return BelongsTo<Patient, $this>
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
