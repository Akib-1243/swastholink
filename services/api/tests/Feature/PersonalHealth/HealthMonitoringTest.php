<?php

declare(strict_types=1);

namespace Tests\Feature\PersonalHealth;

use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

final class HealthMonitoringTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCareScenario();
        $this->grant([
            ['action' => 'read', 'recordKind' => 'observation'],
            ['action' => 'write', 'recordKind' => 'observation'],
        ])->assertCreated();
    }

    public function test_a_patient_lists_their_monitoring_plans(): void
    {
        $this->addPlan('blood_pressure', 'mmHg');

        $this->as($this->patientUser)->getJson('/api/v1/personal-health/health-monitoring')
            ->assertOk()
            ->assertJsonPath('data.0.frequencyText', 'Every morning')
            ->assertJsonPath('data.0.metricCode', 'blood_pressure')
            ->assertJsonPath('data.0.unitCode', 'mmHg');
    }

    public function test_a_patient_lists_the_measurements_they_recorded(): void
    {
        $plan = $this->addPlan('blood_pressure', 'mmHg');
        $this->addMeasurement($plan, 'blood_pressure', 128);

        $this->as($this->patientUser)->getJson('/api/v1/personal-health/health-monitoring/measurements')
            ->assertOk()
            ->assertJsonPath('data.0.value', 128)
            ->assertJsonPath('data.0.metricCode', 'blood_pressure')
            ->assertJsonPath('data.0.recordedByPatient', true)
            ->assertJsonPath('data.0.source', 'manual');
    }

    public function test_a_plan_is_read_with_the_measurements_recorded_against_it(): void
    {
        $plan = $this->addPlan('blood_pressure', 'mmHg');
        $this->addMeasurement($plan, 'blood_pressure', 128);
        $this->addMeasurement($plan, 'blood_pressure', 124, now()->subHour());

        $this->as($this->patientUser)->getJson("/api/v1/personal-health/health-monitoring/{$plan}")
            ->assertOk()
            ->assertJsonPath('id', $plan)
            ->assertJsonPath('metricCode', 'blood_pressure')
            ->assertJsonCount(2, 'measurements')
            ->assertJsonPath('measurements.0.value', 128);
    }

    public function test_the_newest_measurement_comes_first(): void
    {
        $plan = $this->addPlan('weight', 'kg');
        $this->addMeasurement($plan, 'weight', 70, now()->subDay());
        $this->addMeasurement($plan, 'weight', 69, now()->subHour());

        $this->as($this->patientUser)->getJson("/api/v1/personal-health/health-monitoring/{$plan}")
            ->assertOk()
            ->assertJsonPath('measurements.0.value', 69)
            ->assertJsonPath('measurements.1.value', 70);
    }

    public function test_only_the_named_metric_is_listed(): void
    {
        $this->addPlan('weight', 'kg');
        $this->addPlan('heart_rate', 'bpm');

        $this->as($this->patientUser)->getJson('/api/v1/personal-health/health-monitoring?metricType=weight')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.metricCode', 'weight');
    }

    public function test_another_patient_cannot_read_the_plans(): void
    {
        $plan = $this->addPlan('blood_pressure', 'mmHg');
        $stranger = User::factory()->create(['name' => 'Una Stranger']);
        $this->as($stranger)->postJson('/api/v1/patients', [
            'displayName' => 'Una Stranger',
            'birthDate' => '1990-01-01',
            'administrativeGender' => 'female',
        ])->assertCreated();

        $this->getJson('/api/v1/personal-health/health-monitoring')->assertOk()->assertJsonCount(0, 'data');
        $this->getJson("/api/v1/personal-health/health-monitoring/{$plan}")->assertNotFound();
        $this->getJson('/api/v1/personal-health/health-monitoring/measurements')->assertOk()->assertJsonCount(0, 'data');
        $this->postJson("/api/v1/personal-health/health-monitoring/{$plan}/measurements", [
            'value' => 128,
            'valueSecond' => 80,
            'measuredAt' => now()->toIso8601ZuluString(),
        ])->assertNotFound();
    }

    public function test_a_signed_out_visitor_is_refused(): void
    {
        $this->flushSession();
        $this->app->make('auth')->forgetGuards();

        $this->getJson('/api/v1/personal-health/health-monitoring')->assertUnauthorized();
        $this->getJson('/api/v1/personal-health/health-monitoring/measurements')->assertUnauthorized();
    }

    private function addPlan(string $metric, string $unit): string
    {
        return $this->as($this->doctor)->postJson('/api/v1/personal-health/health-monitoring', [
            'patientId' => $this->patient,
            'workspaceId' => $this->workspace,
            'metricCode' => $metric,
            'frequencyText' => 'Every morning',
            'unitCode' => $unit,
            'startsOn' => now()->subDays(2)->toDateString(),
        ])->assertCreated()->json('id');
    }

    private function addMeasurement(string $plan, string $metric, float $value, ?Carbon $measuredAt = null): void
    {
        $this->as($this->patientUser)->postJson("/api/v1/personal-health/health-monitoring/{$plan}/measurements", [
            'value' => $value,
            ...($metric === 'blood_pressure' ? ['valueSecond' => 80] : []),
            'measuredAt' => ($measuredAt ?? now())->toIso8601ZuluString(),
        ])->assertCreated();
    }
}
