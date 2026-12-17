<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthMonitoring\Actions;

use App\Modules\PersonalHealth\HealthMonitoring\Enums\MeasurementSource;
use App\Modules\PersonalHealth\HealthMonitoring\Enums\MonitoringPlanStatus;
use App\Modules\PersonalHealth\HealthMonitoring\Models\HealthMeasurement;
use App\Modules\PersonalHealth\HealthMonitoring\Models\HealthMonitoringPlan;
use App\Modules\PersonalHealth\HealthMonitoring\Requests\StoreHealthMeasurementRequest;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Timestamp;
use Illuminate\Validation\ValidationException;

/** Call inside a transaction, after the access check. */
final class RecordHealthMeasurement
{
    public function handle(StoreHealthMeasurementRequest $request, HealthMonitoringPlan $plan, User $user): HealthMeasurement
    {
        HealthMonitoringPlan::query()->lockForUpdate()->findOrFail($plan->id);
        $plan->refresh();
        $at = Timestamp::from($request, 'measuredAt') ?? now();
        abort_unless($plan->status === MonitoringPlanStatus::Active && $plan->covers($at), 409, 'The plan is not active on this day.');

        $value = $request->float('value');
        $second = $request->validated('valueSecond') === null ? null : $request->float('valueSecond');
        $this->checkSecond($plan, $value, $second);

        // The same reading sent twice, for example after a lost connection, is one reading.
        $earlier = $plan->measurements()->where('measured_at', $at)->where('recorded_by', $user->id)->get()->first(fn (HealthMeasurement $known): bool => (float) $known->value_numeric === $value
            && ($known->value_second === null ? null : (float) $known->value_second) === $second);

        return $earlier ?? $plan->measurements()->create([
            'patient_id' => $plan->patient_id,
            'metric_code' => $plan->metric_code,
            'unit_code' => $plan->unit_code,
            'value_numeric' => $value,
            'value_second' => $second,
            'measured_at' => $at,
            'recorded_by' => $user->id,
            'source' => $request->validated('source') ?? MeasurementSource::Manual,
            'device_label' => $request->validated('deviceLabel'),
        ]);
    }

    private function checkSecond(HealthMonitoringPlan $plan, float $value, ?float $second): void
    {
        $message = match (true) {
            $plan->metric_code !== HealthMonitoringPlan::BLOOD_PRESSURE => $second === null ? null : 'Only a blood pressure has a second number.',
            $second === null => 'A blood pressure needs both numbers.',
            $second >= $value => 'The lower number of a blood pressure is below the upper one.',
            default => null,
        };
        if ($message !== null) {
            throw ValidationException::withMessages(['valueSecond' => [$message]]);
        }
    }
}
