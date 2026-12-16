<?php

declare(strict_types=1);

namespace Tests\Feature\Scheduling;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

final class DoubleBookingPreventionTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    public function test_two_clinicians_cannot_book_the_same_patient_at_the_same_time(): void
    {
        $this->createCareScenario();
        $this->connect();
        $other = ['workspaceId' => $this->rivalWorkspace];
        $this->grant([['action' => 'read', 'recordKind' => 'encounter']], ['recipientWorkspaceId' => $this->rivalWorkspace])->assertCreated();
        $start = ['startsAt' => now()->addDay()->startOfHour()->toIso8601ZuluString()];
        $scope = ['workspaceId' => $this->workspace];
        $slot = $this->as($this->doctor)->postJson('/api/v1/schedules', $scope + $start)->assertCreated()->json('id');
        $this->postJson('/api/v1/schedules', $scope + $start)->assertConflict();
        $id = $this->postJson('/api/v1/appointments', $scope + ['patientId' => $this->patient, 'scheduleId' => $slot])->assertCreated()->json('id');
        $second = $this->as($this->rival)->postJson('/api/v1/schedules', $other + $start)->assertCreated()->json('id');
        $booking = $other + ['patientId' => $this->patient, 'scheduleId' => $second];
        $this->postJson('/api/v1/appointments', $booking)->assertConflict();
        $this->as($this->doctor)->postJson("/api/v1/appointments/{$id}/cancel", $scope + ['version' => 1])->assertOk();
        $this->as($this->rival)->postJson('/api/v1/appointments', $booking)->assertCreated();
    }
}
