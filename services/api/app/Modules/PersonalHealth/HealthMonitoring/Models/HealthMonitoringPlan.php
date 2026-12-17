<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthMonitoring\Models;

use App\Modules\PersonalHealth\HealthMonitoring\Enums\MeasurementMetric;
use App\Modules\PersonalHealth\HealthMonitoring\Enums\TargetDirection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $id
 * @property string $patient_id
 * @property string $name
 * @property MeasurementMetric $metric_type
 * @property string|null $unit
 * @property float|null $target_value
 * @property TargetDirection $target_direction
 * @property int $frequency_days
 * @property \Illuminate\Support\Carbon $started_at
 * @property \Illuminate\Support\Carbon|null $ended_at
 * @property string|null $notes
 * @property int $version
 */
final class HealthMonitoringPlan extends Model
{
    use HasUuids;

    protected $fillable = ['patient_id', 'name', 'metric_type', 'unit', 'target_value',
        'target_direction', 'frequency_days', 'started_at', 'ended_at', 'notes'];

    protected $table = 'health_monitoring_plans';

    protected $attributes = ['version' => 1];

    protected $casts = [
        'metric_type' => MeasurementMetric::class,
        'target_direction' => TargetDirection::class,
        'target_value' => 'float',
        'frequency_days' => 'integer',
        'started_at' => 'immutable_datetime',
        'ended_at' => 'immutable_datetime',
        'version' => 'integer',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(\App\Modules\HealthcareNetwork\Patients\Models\Patient::class, 'patient_id');
    }

    public function measurements(): HasMany
    {
        return $this->hasMany(HealthMeasurement::class, 'health_monitoring_plan_id');
    }
}
