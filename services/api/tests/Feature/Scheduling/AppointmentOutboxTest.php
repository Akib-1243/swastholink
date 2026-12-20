<?php

declare(strict_types=1);

namespace Tests\Feature\Scheduling;

use App\Modules\SharedServices\Notifications\Models\OutboxEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Tests\Feature\Support\AssertsOutboxPayload;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

/** Outbox producers for appointments (Slice 6): booking, confirmation, cancellation and reschedule each write one event. */
final class AppointmentOutboxTest extends TestCase
{
    use AssertsOutboxPayload, CareScenario, RefreshDatabase;

    private const PATH = '/api/v1';

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCareScenario();
    }

    /**
     * @return Collection<int, OutboxEvent>
     */
    private function events(string $type)
    {
        return OutboxEvent::query()->where('event_type', $type)->get();
    }

    public function test_an_automatic_booking_writes_appointment_confirmed_and_a_patient_cancel_writes_cancelled(): void
    {
        [, $slot] = $this->planWithSlot();
        $id = $this->as($this->patientUser)->postJson(self::PATH."/slots/{$slot}/book", [])
            ->assertCreated()->assertJsonPath('status', 'confirmed')->json('id');

        $confirmed = $this->events('appointment.confirmed');
        $this->assertCount(1, $confirmed);
        $event = $confirmed->first();
        $this->assertSame('appointment', $event->subject_type);
        $this->assertSame($id, $event->subject_id);
        $this->assertSamePayload(['appointmentId' => $id], $event->payload);
        $this->assertNull($event->processed_at);
        $this->assertSame(0, $event->attempts);

        $this->as($this->patientUser)->postJson(self::PATH."/my/appointments/{$id}/cancel", ['reasonCode' => 'changed_mind'])->assertOk();

        $cancelled = $this->events('appointment.cancelled');
        $this->assertCount(1, $cancelled);
        $this->assertSame($id, $cancelled->first()->subject_id);
        $this->assertSamePayload(['appointmentId' => $id, 'reasonCode' => 'changed_mind'], $cancelled->first()->payload);
    }

    public function test_an_approval_booking_writes_requested_and_the_provider_confirm_writes_confirmed(): void
    {
        [, $slot] = $this->planWithSlot(['bookingMode' => 'approval']);
        $id = $this->as($this->patientUser)->postJson(self::PATH."/slots/{$slot}/book", [])
            ->assertCreated()->assertJsonPath('status', 'requested')->json('id');

        $requested = $this->events('appointment.requested');
        $this->assertCount(1, $requested);
        $this->assertSame($id, $requested->first()->subject_id);
        $this->assertCount(0, $this->events('appointment.confirmed'));

        $this->as($this->doctor)->postJson(self::PATH."/appointments/{$id}/confirm", ['workspaceId' => $this->workspace, 'version' => 1])
            ->assertOk()->assertJsonPath('status', 'confirmed');

        $confirmed = $this->events('appointment.confirmed');
        $this->assertCount(1, $confirmed);
        $this->assertSame($id, $confirmed->first()->subject_id);
        $this->assertSamePayload(['appointmentId' => $id], $confirmed->first()->payload);
        $this->assertCount(1, $this->events('appointment.requested'));
    }

    public function test_a_patient_reschedule_writes_cancelled_rescheduled_and_confirmed_for_the_new_row(): void
    {
        [$plan, $slot] = $this->planWithSlot();
        $second = (string) DB::table('schedule_slots')->where('schedule_id', $plan)->orderBy('starts_at')->skip(1)->value('id');
        $id = $this->as($this->patientUser)->postJson(self::PATH."/slots/{$slot}/book", [])->assertCreated()->json('id');

        $this->as($this->patientUser)->postJson(self::PATH."/my/appointments/{$id}/reschedule", ['slotId' => $second, 'version' => 1])
            ->assertCreated();

        $confirmed = $this->events('appointment.confirmed');
        $this->assertCount(2, $confirmed);
        $newId = $confirmed->firstWhere('subject_id', '!=', $id)?->subject_id;
        $this->assertNotNull($newId);

        $cancelled = $this->events('appointment.cancelled');
        $this->assertCount(1, $cancelled);
        $this->assertSame($id, $cancelled->first()->subject_id);
        $this->assertSamePayload(['appointmentId' => $id, 'reasonCode' => 'rescheduled', 'rescheduledTo' => $newId], $cancelled->first()->payload);
    }

    /**
     * @param  array<string, mixed>  $plan
     * @return array{0: string, 1: string} plan id and its first slot id
     */
    private function planWithSlot(array $plan = []): array
    {
        $scope = ['workspaceId' => $this->workspace];
        $id = $this->as($this->doctor)->postJson(self::PATH.'/schedule-plans', $scope + $plan + ['visitMode' => 'in_person'])
            ->assertCreated()->json('id');
        $this->as($this->doctor)->postJson(self::PATH."/schedule-plans/{$id}/rules", $scope + [
            'weekday' => 0, 'startsAt' => '17:00', 'endsAt' => '17:30', 'validFrom' => '2026-01-01',
        ])->assertCreated();
        $sunday = Carbon::parse('next sunday', 'Asia/Dhaka')->toDateString();
        $this->as($this->doctor)->postJson(self::PATH."/schedule-plans/{$id}/generate", $scope + ['from' => $sunday, 'to' => $sunday])
            ->assertOk()->assertJsonPath('created', 2);

        return [$id, (string) DB::table('schedule_slots')->where('schedule_id', $id)->orderBy('starts_at')->value('id')];
    }
}
