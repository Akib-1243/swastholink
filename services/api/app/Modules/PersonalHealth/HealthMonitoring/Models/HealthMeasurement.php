<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthMonitoring\Models;

use App\Modules\PersonalHealth\HealthMonitoring\Enums\MeasurementMetric;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property string $patient_id
 * @property string|null $health_monitoring_plan_id
 * @property MeasurementMetric $metric_type
 * @property string|null $unit
 * @property float $value
 * @property \Illuminate\Support\Carbon $measured_at
 * @property string $source
 * @property string|null $notes
 * @property int $version
 */
final class HealthMeasurement extends Model
{
    use HasUuids;

    protected $fillable = ['patient_id', 'health_monitoring_plan_id', 'metric_type', 'unit',
        'value', 'measured_at', 'source', 'notes'];

    protected $table = 'health_measurements';

    protected $attributes = ['version' => 1];

    protected $casts = [
        'metric_type' => MeasurementMetric::class,
        'value' => 'float',
        'measured_at' => 'immutable_datetime',
        'version' => 'integer',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(\App\Modules\HealthcareNetwork\Patients\Models\Patient::class, 'patient_id');
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(HealthMonitoringPlan::class, 'health_monitoring_plan_id');
    }
}
