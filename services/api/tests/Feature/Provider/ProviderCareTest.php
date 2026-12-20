<?php

declare(strict_types=1);

namespace Tests\Feature\Provider;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

final class ProviderCareTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCareScenario();
    }

    public function test_workspace_directory_schedule_and_totals(): void
    {
        $this->connect();
        $scope = ['workspaceId' => $this->workspace];
        $query = '?'.http_build_query($scope);
        $this->as($this->doctor)->getJson('/api/v1/patients'.$query)->assertOk()->assertJsonPath('data.0.access', 'connected');
        $time = now()->addDay()->startOfHour();
        $slot = $this->postJson('/api/v1/schedules', $scope + ['startsAt' => $time->toIso8601ZuluString()])->assertCreated()->json('id');
        $next = $this->postJson('/api/v1/schedules', $scope + ['startsAt' => $time->addHour()->toIso8601ZuluString()])->assertCreated()->json('id');
        $body = $scope + ['patientId' => $this->patient, 'scheduleId' => $slot];
        $id = $this->postJson('/api/v1/appointments', $body)->assertCreated()->json('id');
        $this->postJson('/api/v1/appointments', $body)->assertConflict();
        $this->getJson('/api/v1/schedules/'.$slot.$query)->assertOk()->assertJsonPath('booked', true);
        $this->patchJson('/api/v1/schedules/'.$slot, $scope + ['available' => true, 'version' => 2])->assertConflict();
        $this->getJson('/api/v1/appointments'.$query.'&day='.$time->copy()->subHour()->setTimezone('Asia/Dhaka')->toDateString())->assertJsonPath('meta.total', 1);
        $this->getJson('/api/v1/appointments'.$query)->assertOk()->assertJsonPath('data.0.id', $id);
        $this->getJson('/api/v1/dashboards/workspace'.$query)->assertOk()->assertJson(['patients' => 1, 'pending' => 1, 'completed' => 0]);
        $path = "/api/v1/appointments/{$id}";
        $this->postJson($path.'/confirm', $scope + ['version' => 1])->assertOk()->assertJsonPath('status', 'confirmed');
        $this->postJson($path.'/cancel', $scope + ['version' => 1])->assertConflict();
        $this->postJson($path.'/reschedule', $scope + ['version' => 2, 'scheduleId' => $next])->assertOk();
        $this->postJson($path.'/cancel', $scope + ['version' => 3])->assertOk()->assertJsonPath('status', 'cancelled');
        $this->getJson('/api/v1/schedules'.$query.'&available=1')->assertJsonPath('meta.total', 2);
        $this->as($this->rival)->getJson($path.$query)->assertForbidden();
        $this->getJson($path.'?workspaceId='.$this->rivalWorkspace)->assertNotFound();
    }

    public function test_orders_and_prescriptions_require_current_consent(): void
    {
        $scope = ['workspaceId' => $this->workspace];
        $query = '?'.http_build_query($scope);
        $body = $scope + ['patientId' => $this->patient, 'testName' => 'Synthetic panel'];
        $this->as($this->doctor)->postJson('/api/v1/diagnostic-orders', $body)->assertForbidden();
        $consent = $this->grant([
            ['action' => 'read', 'recordKind' => 'diagnostic_report'],
            ['action' => 'write', 'recordKind' => 'diagnostic_report'],
            ['action' => 'read', 'recordKind' => 'prescription'],
            ['action' => 'write', 'recordKind' => 'prescription'],
        ])->assertCreated()->json('id');
        $order = $this->as($this->doctor)->postJson('/api/v1/diagnostic-orders', $body)->assertCreated()->json('id');
        $this->postJson("/api/v1/diagnostic-orders/{$order}/cancel", $scope + ['version' => 1])->assertOk();
        $rx = $this->postJson('/api/v1/prescriptions', $scope + ['patientId' => $this->patient,
            'eventAt' => now()->toIso8601ZuluString(), 'medication' => 'Synthetic item', 'instructions' => 'Fixture'])->assertCreated()->json('id');
        $path = "/api/v1/prescriptions/{$rx}";
        $this->postJson($path.'/amendments'.$query, ['version' => 1, 'reasonCode' => 'incorrect_entry', 'instructions' => 'Correction'])
            ->assertOk()->assertJsonPath('record.amendments.0.previousContent.instructions', 'Fixture');
        $this->postJson($path.'/cancel'.$query, ['version' => 2, 'reasonCode' => 'status_change', 'cancelled' => true])->assertOk()->assertJsonPath('cancelled', true);
        $this->getJson('/api/v1/prescriptions'.$query)->assertJsonPath('meta.total', 1);
        $this->as($this->patientUser)->postJson("/api/v1/consents/{$consent}/revoke")->assertOk();
        $this->as($this->doctor)->getJson($path.$query)->assertNotFound();
        $this->getJson('/api/v1/diagnostic-orders'.$query)->assertJsonPath('meta.total', 0);
    }

    public function test_reporting_an_order_links_the_observation_and_prevents_cancellation(): void
    {
        $this->grant([
            ['action' => 'read', 'recordKind' => 'diagnostic_report'],
            ['action' => 'write', 'recordKind' => 'diagnostic_report'],
            ['action' => 'read', 'recordKind' => 'observation'],
            ['action' => 'write', 'recordKind' => 'observation'],
        ])->assertCreated();
        $scope = ['workspaceId' => $this->workspace, 'patientId' => $this->patient];
        $order = $this->as($this->doctor)->postJson('/api/v1/diagnostic-orders', $scope + ['testName' => 'Fixture'])->assertCreated()->json('id');
        $entry = $scope + ['eventAt' => now()->toIso8601ZuluString()];
        $obs = $this->postJson('/api/v1/observations', $entry + ['valueKind' => 'text', 'display' => 'Fixture', 'value' => 'Synthetic'])->assertCreated()->json('id');
        $report = $entry + ['title' => 'Fixture', 'observationIds' => [$obs], 'reportStatus' => 'final', 'orderId' => $order];
        $this->postJson('/api/v1/diagnostic-results', $report + ['orderVersion' => 2])->assertConflict();
        $id = $this->postJson('/api/v1/diagnostic-results', $report + ['orderVersion' => 1])->assertCreated()->assertJsonPath('results.0.content.value', 'Synthetic')->json('id');
        $this->getJson("/api/v1/diagnostic-orders/{$order}?workspaceId={$this->workspace}")->assertJson(['status' => 'reported', 'resultId' => $id]);
        $this->postJson("/api/v1/diagnostic-orders/{$order}/cancel", $scope + ['version' => 2])->assertConflict();
    }

    public function test_a_preliminary_result_keeps_the_order_open_until_a_final_one_answers_it(): void
    {
        $this->grant([
            ['action' => 'read', 'recordKind' => 'diagnostic_report'],
            ['action' => 'write', 'recordKind' => 'diagnostic_report'],
            ['action' => 'read', 'recordKind' => 'observation'],
            ['action' => 'write', 'recordKind' => 'observation'],
        ])->assertCreated();
        $scope = ['workspaceId' => $this->workspace, 'patientId' => $this->patient];
        $order = $this->as($this->doctor)->postJson('/api/v1/diagnostic-orders', $scope + ['testName' => 'Fixture'])->assertCreated()->json('id');
        $entry = $scope + ['eventAt' => now()->toIso8601ZuluString()];
        $obs = $this->postJson('/api/v1/observations', $entry + ['valueKind' => 'text', 'display' => 'Fixture', 'value' => 'Synthetic'])->assertCreated()->json('id');
        $report = $entry + ['title' => 'Fixture', 'observationIds' => [$obs], 'orderId' => $order];

        // A draft answer is recorded, but the order is still waiting for its final report.
        $preliminary = $this->postJson('/api/v1/diagnostic-results', $report + ['reportStatus' => 'preliminary', 'orderVersion' => 1])
            ->assertCreated()->assertJsonPath('reportStatus', 'preliminary')->json('id');
        $this->getJson("/api/v1/diagnostic-orders/{$order}?workspaceId={$this->workspace}")
            ->assertOk()->assertJson(['status' => 'ordered', 'resultId' => null]);

        // A final report at the current order version answers it and links the result.
        $final = $this->postJson('/api/v1/diagnostic-results', $report + ['reportStatus' => 'final', 'orderVersion' => 1])
            ->assertCreated()->assertJsonPath('reportStatus', 'final')->json('id');
        $this->assertNotSame($preliminary, $final);
        $this->getJson("/api/v1/diagnostic-orders/{$order}?workspaceId={$this->workspace}")
            ->assertOk()->assertJson(['status' => 'reported', 'resultId' => $final]);

        // A preliminary result cannot be added to an order that is already answered or cancelled.
        $cancelled = $this->as($this->doctor)->postJson('/api/v1/diagnostic-orders', $scope + ['testName' => 'Other'])->assertCreated()->json('id');
        $this->postJson("/api/v1/diagnostic-orders/{$cancelled}/cancel", $scope + ['version' => 1])->assertOk();
        $other = ['title' => 'Other', 'observationIds' => [$obs], 'reportStatus' => 'preliminary', 'orderId' => $cancelled, 'orderVersion' => 2];
        $this->postJson('/api/v1/diagnostic-results', $entry + $other)->assertConflict();
        $this->assertDatabaseCount('diagnostic_reports', 2);
    }
}
