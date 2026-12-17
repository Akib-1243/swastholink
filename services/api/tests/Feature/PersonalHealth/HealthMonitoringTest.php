<?php

declare(strict_types=1);

namespace Tests\Feature\PersonalHealth;

use App\Modules\PersonalHealth\HealthMonitoring\Models\HealthMeasurement;
use App\Modules\PersonalHealth\HealthMonitoring\Models\HealthMonitoringPlan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

final class HealthMonitoringTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCareScenario();
    }

    public function test_a_patient_lists_their_monitoring_plans(): void
    {
        $this->addPlan('Morning blood pressure', 'blood_pressure');

        $this->as($this->patientUser)->getJson('/api/v1/personal-health/health-monitoring')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Morning blood pressure')
            ->assertJsonPath('data.0.metricType', 'blood_pressure')
            ->assertJsonPath('data.0.metricLabel', 'Blood pressure')
            ->assertJsonPath('data.0.unit', 'mmHg');
    }

    public function test_a_patient_lists_the_measurements_they_recorded(): void
    {
        $plan = $this->addPlan('Morning blood pressure', 'blood_pressure');
        $this->addMeasurement($plan, 'blood_pressure', 128);

        $this->as($this->patientUser)->getJson('/api/v1/personal-health/health-monitoring/measurements')
            ->assertOk()
            ->assertJsonPath('data.0.value', 128)
            ->assertJsonPath('data.0.metricLabel', 'Blood pressure')
            ->assertJsonPath('data.0.source', 'manual');
    }

    public function test_a_plan_is_read_with_the_measurements_recorded_against_it(): void
    {
        $plan = $this->addPlan('Morning blood pressure', 'blood_pressure');
        $this->addMeasurement($plan, 'blood_pressure', 128);
        $this->addMeasurement($plan, 'blood_pressure', 124);

        $this->as($this->patientUser)->getJson("/api/v1/personal-health/health-monitoring/{$plan->id}")
            ->assertOk()
            ->assertJsonPath('plan.name', 'Morning blood pressure')
            ->assertJsonCount(2, 'measurements')
            ->assertJsonPath('measurements.0.value', 128);
    }

    public function test_the_newest_measurement_comes_first(): void
    {
        $plan = $this->addPlan('Weight check', 'weight');
        $this->addMeasurement($plan, 'weight', 70, '2026-01-01T08:00:00Z');
        $this->addMeasurement($plan, 'weight', 69, '2026-02-01T08:00:00Z');

        $this->as($this->patientUser)->getJson("/api/v1/personal-health/health-monitoring/{$plan->id}")
            ->assertOk()
            ->assertJsonPath('measurements.0.value', 69)
            ->assertJsonPath('measurements.1.value', 70);
    }

    public function test_only_the_named_metric_is_listed(): void
    {
        $this->addPlan('Weight check', 'weight');
        $this->addPlan('Heart rate check', 'heart_rate');

        $this->as($this->patientUser)->getJson('/api/v1/personal-health/health-monitoring?metricType=weight')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Weight check');
    }

    public function test_another_patient_cannot_read_the_plans(): void
    {
        $plan = $this->addPlan('Morning blood pressure', 'blood_pressure');
        $stranger = \App\Modules\Platform\Identity\Models\User::factory()->create(['name' => 'Una Stranger']);

        $this->as($stranger)->getJson('/api/v1/personal-health/health-monitoring')->assertForbidden();
        $this->as($stranger)->getJson("/api/v1/personal-health/health-monitoring/{$plan->id}")->assertForbidden();
        $this->as($stranger)->getJson('/api/v1/personal-health/health-monitoring/measurements')->assertForbidden();
    }

    public function test_a_signed_out_visitor_is_refused(): void
    {
        $this->flushSession();
        $this->app->make('auth')->forgetGuards();

        $this->getJson('/api/v1/personal-health/health-monitoring')->assertUnauthorized();
        $this->getJson('/api/v1/personal-health/health-monitoring/measurements')->assertUnauthorized();
    }

    private function addPlan(string $name, string $metricType): HealthMonitoringPlan
    {
        return HealthMonitoringPlan::query()->create([
            'patient_id' => $this->patient,
            'name' => $name,
            'metric_type' => $metricType,
            'target_value' => 120,
            'target_direction' => 'below',
            'frequency_days' => 1,
            'started_at' => now(),
        ]);
    }

    private function addMeasurement(
        HealthMonitoringPlan $plan,
        string $metricType,
        float $value,
        ?string $measuredAt = null
    ): HealthMeasurement {
        return HealthMeasurement::query()->create([
            'patient_id' => $this->patient,
            'health_monitoring_plan_id' => $plan->id,
            'metric_type' => $metricType,
            'value' => $value,
            'measured_at' => $measuredAt ?? now(),
            'source' => 'manual',
        ]);
    }
}
