<?php

declare(strict_types=1);

namespace Tests\Feature\Scheduling;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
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

    public function test_one_off_times_and_slot_bookings_share_the_professionals_time(): void
    {
        $this->createCareScenario();
        $this->connect();
        $scope = ['workspaceId' => $this->workspace];
        $sunday = Carbon::parse('next sunday', 'Asia/Dhaka');
        $plan = $this->as($this->doctor)->postJson('/api/v1/schedule-plans', $scope + ['visitMode' => 'in_person'])->assertCreated()->json('id');
        $this->as($this->doctor)->postJson("/api/v1/schedule-plans/{$plan}/rules", $scope + [
            'weekday' => 0, 'startsAt' => '17:00', 'endsAt' => '17:30', 'validFrom' => '2026-01-01',
        ])->assertCreated();
        $this->as($this->doctor)->postJson("/api/v1/schedule-plans/{$plan}/generate", $scope + [
            'from' => $sunday->toDateString(), 'to' => $sunday->toDateString(),
        ])->assertOk();
        $slot = (string) DB::table('schedule_slots')->where('schedule_id', $plan)->orderBy('starts_at')->value('id');
        $this->as($this->patientUser)->postJson("/api/v1/slots/{$slot}/book", [])->assertCreated();

        // Offering a one-off time already taken inside a booked slot is refused.
        $this->as($this->doctor)->postJson('/api/v1/schedules', $scope + [
            'startsAt' => $sunday->copy()->setTime(17, 0)->utc()->toIso8601ZuluString(),
        ])->assertConflict();

        // A one-off time at a free moment is booked, and a later slot covering that moment cannot be booked.
        $monday = Carbon::parse('next monday 10:00', 'Asia/Dhaka')->utc();
        $oneOff = $this->as($this->doctor)->postJson('/api/v1/schedules', $scope + ['startsAt' => $monday->toIso8601ZuluString()])
            ->assertCreated()->json('id');
        $this->as($this->doctor)->postJson('/api/v1/appointments', $scope + ['patientId' => $this->patient, 'scheduleId' => $oneOff])
            ->assertCreated()->assertJsonPath('status', 'pending');
        $video = $this->as($this->doctor)->postJson('/api/v1/schedule-plans', $scope + ['visitMode' => 'video'])->assertCreated()->json('id');
        $this->as($this->doctor)->postJson("/api/v1/schedule-plans/{$video}/rules", $scope + [
            'weekday' => 1, 'startsAt' => '10:00', 'endsAt' => '11:00', 'validFrom' => '2026-01-01',
        ])->assertCreated();
        $day = $monday->copy()->setTimezone('Asia/Dhaka')->toDateString();
        $this->as($this->doctor)->postJson("/api/v1/schedule-plans/{$video}/generate", $scope + ['from' => $day, 'to' => $day])->assertOk();
        $videoSlot = (string) DB::table('schedule_slots')->where('schedule_id', $video)->orderBy('starts_at')->value('id');
        $this->as($this->patientUser)->postJson("/api/v1/slots/{$videoSlot}/book", [])->assertConflict();
    }
}
