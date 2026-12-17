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
        $this->addPlan('blood_pressure');

        $this->as($this->patientUser)->getJson('/api/v1/personal-health/health-monitoring')
            ->assertOk()
            ->assertJsonPath('data.0.metricCode', 'blood_pressure')
            ->assertJsonPath('data.0.unitCode', 'mmHg')
            ->assertJsonPath('data.0.frequencyText', 'daily');
    }

    public function test_a_patient_lists_the_measurements_they_recorded(): void
    {
        $plan = $this->addPlan('blood_pressure');
        $this->addMeasurement($plan, 'blood_pressure', 128);

        $this->as($this->patientUser)->getJson('/api/v1/personal-health/health-monitoring/measurements')
            ->assertOk()
            ->assertJsonPath('data.0.value', 128)
            ->assertJsonPath('data.0.metricCode', 'blood_pressure')
            ->assertJsonPath('data.0.source', 'manual');
    }

    public function test_a_plan_is_read_with_the_measurements_recorded_against_it(): void
    {
        $plan = $this->addPlan('blood_pressure');
        $this->addMeasurement($plan, 'blood_pressure', 128, '2026-01-02T08:00:00Z');
        $this->addMeasurement($plan, 'blood_pressure', 124, '2026-01-01T08:00:00Z');

        $this->as($this->patientUser)->getJson("/api/v1/personal-health/health-monitoring/{$plan->id}")
            ->assertOk()
            ->assertJsonPath('metricCode', 'blood_pressure')
            ->assertJsonCount(2, 'measurements')
            ->assertJsonPath('measurements.0.value', 128);
    }

    public function test_the_newest_measurement_comes_first(): void
    {
        $plan = $this->addPlan('weight', 'kg');
        $this->addMeasurement($plan, 'weight', 70, '2026-01-01T08:00:00Z');
        $this->addMeasurement($plan, 'weight', 69, '2026-02-01T08:00:00Z');

        $this->as($this->patientUser)->getJson("/api/v1/personal-health/health-monitoring/{$plan->id}")
            ->assertOk()
            ->assertJsonPath('measurements.0.value', 69)
            ->assertJsonPath('measurements.1.value', 70);
    }

    public function test_only_the_named_metric_is_listed(): void
    {
        $weightPlan = $this->addPlan('weight', 'kg');
        $heartPlan = $this->addPlan('heart_rate', 'bpm');
        $this->addMeasurement($weightPlan, 'weight', 70);
        $this->addMeasurement($heartPlan, 'heart_rate', 72);

        $this->as($this->patientUser)->getJson('/api/v1/personal-health/health-monitoring/measurements?metricType=weight')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.metricCode', 'weight');
    }

    public function test_another_patient_cannot_read_the_plans(): void
    {
        $plan = $this->addPlan('blood_pressure');
        $stranger = \App\Modules\Platform\Identity\Models\User::factory()->create(['name' => 'Una Stranger']);

        $this->as($stranger)->getJson('/api/v1/personal-health/health-monitoring')->assertOk()->assertJsonCount(0, 'data');
        $this->as($stranger)->getJson("/api/v1/personal-health/health-monitoring/{$plan->id}")->assertNotFound();
        $this->as($stranger)->getJson('/api/v1/personal-health/health-monitoring/measurements')->assertForbidden();
    }

    public function test_a_signed_out_visitor_is_refused(): void
    {
        $this->flushSession();
        $this->app->make('auth')->forgetGuards();

        $this->getJson('/api/v1/personal-health/health-monitoring')->assertUnauthorized();
        $this->getJson('/api/v1/personal-health/health-monitoring/measurements')->assertUnauthorized();
    }

    private function addPlan(string $metricCode, string $unitCode = 'mmHg', string $frequencyText = 'daily'): HealthMonitoringPlan
    {
        return HealthMonitoringPlan::query()->create([
            'patient_id' => $this->patient,
            'workspace_id' => $this->workspace,
            'metric_code' => $metricCode,
            'frequency_text' => $frequencyText,
            'unit_code' => $unitCode,
            'target_high' => '120',
            'starts_on' => now()->toDateString(),
        ]);
    }

    private function addMeasurement(
        HealthMonitoringPlan $plan,
        string $metricCode,
        float $value,
        ?string $measuredAt = null
    ): HealthMeasurement {
        return HealthMeasurement::query()->create([
            'patient_id' => $this->patient,
            'plan_id' => $plan->id,
            'metric_code' => $metricCode,
            'value_numeric' => (string) $value,
            'unit_code' => $plan->unit_code,
            'measured_at' => $measuredAt ?? now(),
            'recorded_by' => $this->patientUser->id,
            'source' => 'manual',
        ]);
    }
}
