<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthMonitoring\Models;

use App\Modules\CareDelivery\CareEpisodes\Models\CareRecord;
use App\Modules\PersonalHealth\HealthMonitoring\Enums\MonitoringPlanStatus;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * A clinician asks the patient to measure something at home, for example blood pressure every morning.
 *
 * @property string $patient_id
 * @property string $workspace_id
 * @property string $metric_code
 * @property string $frequency_text
 * @property string|null $target_low
 * @property string|null $target_high
 * @property string $unit_code
 * @property Carbon $starts_on
 * @property Carbon|null $ends_on
 * @property string|null $ordered_by
 * @property MonitoringPlanStatus $status
 */
final class HealthMonitoringPlan extends CareRecord
{
    /** The only metric with two numbers. */
    public const string BLOOD_PRESSURE = 'blood_pressure';

    protected $fillable = ['patient_id', 'workspace_id', 'metric_code', 'frequency_text', 'target_low', 'target_high', 'unit_code', 'starts_on', 'ends_on', 'ordered_by', 'status'];

    protected $attributes = ['status' => 'active', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['starts_on' => 'date:Y-m-d', 'ends_on' => 'date:Y-m-d', 'status' => MonitoringPlanStatus::class];
    }

    /**
     * @return HasMany<HealthMeasurement, $this>
     */
    public function measurements(): HasMany
    {
        return $this->hasMany(HealthMeasurement::class, 'plan_id');
    }

    /** Days follow Dhaka. */
    public function covers(Carbon $moment): bool
    {
        $day = $moment->copy()->setTimezone('Asia/Dhaka')->toDateString();

        return $day >= $this->starts_on->toDateString() && ($this->ends_on === null || $day <= $this->ends_on->toDateString());
    }

    public function patientId(): string
    {
        return $this->patient_id;
    }

    public function workspaceId(): string
    {
        return $this->workspace_id;
    }
}
