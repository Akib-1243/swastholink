<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthMonitoring\Services;

use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\HealthcareNetwork\Patients\Queries\PatientQuery;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\PersonalHealth\HealthMonitoring\Models\HealthMeasurement;
use App\Modules\PersonalHealth\HealthMonitoring\Models\HealthMonitoringPlan;
use App\Shared\Http\Page;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/**
 * A patient's own monitoring plans and the measurements recorded against them.
 * Only the patient may read them.
 */
final class HealthMonitoringService
{
    public function __construct(private PatientQuery $patients) {}

    /**
     * @return LengthAwarePaginator<int, HealthMonitoringPlan>
     */
    public function paginatePlans(User $user, int $perPage, ?string $metricType = null): LengthAwarePaginator
    {
        $patient = $this->ownPatient($user);

        return HealthMonitoringPlan::query()->where('patient_id', $patient->id)
            ->when($metricType !== null && $metricType !== '', fn ($query) => $query->where('metric_type', $metricType))
            ->orderByDesc('started_at')->orderBy('id')
            ->paginate($perPage);
    }

    /**
     * @return LengthAwarePaginator<int, HealthMeasurement>
     */
    public function paginateMeasurements(User $user, int $perPage, ?string $metricType = null): LengthAwarePaginator
    {
        $patient = $this->ownPatient($user);

        return HealthMeasurement::query()->where('patient_id', $patient->id)
            ->when($metricType !== null && $metricType !== '', fn ($query) => $query->where('metric_type', $metricType))
            ->orderByDesc('measured_at')->orderBy('id')
            ->paginate($perPage);
    }

    /** One plan of the signed-in patient, with its measurements attached. */
    public function findPlan(User $user, string $id): HealthMonitoringPlan
    {
        $patient = $this->ownPatient($user);
        $plan = HealthMonitoringPlan::query()->where('patient_id', $patient->id)->findOrFail($id);

        return $plan;
    }

    /** The signed-in patient's own profile. */
    public function ownPatient(User $user): Patient
    {
        $patient = Patient::query()->where('user_id', $user->id)->where('status', 'active')->first();
        abort_if($patient === null, 403, 'You do not have a patient profile.');

        return $patient;
    }

    /**
     * The measurements of one plan, newest first.
     *
     * @return LengthAwarePaginator<int, HealthMeasurement>
     */
    public function measurementsForPlan(HealthMonitoringPlan $plan, int $perPage): LengthAwarePaginator
    {
        return $this->measurementQuery($plan)->paginate($perPage);
    }

    /**
     * @param  Builder<HealthMeasurement>  $query
     *
     * @return Builder<HealthMeasurement>
     */
    public function measurementQuery(HealthMonitoringPlan $plan): Builder
    {
        return HealthMeasurement::query()->where('health_monitoring_plan_id', $plan->id)
            ->orderByDesc('measured_at')->orderBy('id');
    }
}
