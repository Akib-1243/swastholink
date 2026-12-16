<?php

declare(strict_types=1);

namespace Tests\Feature\Scheduling;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

final class AppointmentBookingTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    public function test_booking_requires_a_visible_patient_and_an_open_time(): void
    {
        $this->createCareScenario();
        $scope = ['workspaceId' => $this->workspace];
        $start = now()->addDay()->startOfHour();
        $this->as($this->doctor)->postJson('/api/v1/schedules', $scope + ['startsAt' => $start->copy()->addMinute()->toIso8601ZuluString()])->assertUnprocessable();
        $slot = $this->postJson('/api/v1/schedules', $scope + ['startsAt' => $start->toIso8601ZuluString()])->assertCreated()->json('id');
        $day = $start->copy()->setTimezone('Asia/Dhaka');
        $this->getJson("/api/v1/schedules?workspaceId={$this->workspace}&day=".$day->toDateString())->assertJsonPath('meta.total', 1);
        $this->getJson("/api/v1/schedules?workspaceId={$this->workspace}&day=".$day->addDay()->toDateString())->assertJsonPath('meta.total', 0);
        $booking = $scope + ['patientId' => $this->patient, 'scheduleId' => $slot];
        $this->postJson('/api/v1/appointments', $booking)->assertNotFound();
        $this->connect();
        $this->patchJson("/api/v1/schedules/{$slot}", $scope + ['version' => 1, 'available' => false])->assertOk();
        $this->postJson('/api/v1/appointments', $booking)->assertConflict();
        $this->patchJson("/api/v1/schedules/{$slot}", $scope + ['version' => 2, 'available' => true])->assertOk();
        $this->postJson('/api/v1/appointments', $booking)->assertCreated()->assertJsonPath('status', 'pending');
        $this->assertDatabaseCount('appointments', 1);
    }
}
