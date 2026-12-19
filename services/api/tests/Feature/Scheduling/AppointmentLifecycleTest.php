<?php

declare(strict_types=1);

namespace Tests\Feature\Scheduling;

use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Notifications\Models\Notification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

/**
 * What happens to an appointment after it is booked (owner decisions, 19 December 2026):
 * the patient reads, edits and moves their own; the provider answers, moves and closes
 * it; platform staff only read. Nothing is ever deleted: cancelling keeps the record.
 */
final class AppointmentLifecycleTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    private const PATH = '/api/v1';

    /** @var array{workspaceId: string} */
    private array $scope;

    private Carbon $sunday;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCareScenario();
        $this->scope = ['workspaceId' => $this->workspace];
        $this->sunday = Carbon::parse('next sunday', 'Asia/Dhaka');
    }

    public function test_a_patient_reads_edits_and_moves_their_own_appointment(): void
    {
        [$first, $second] = $this->openSlots('automatic');
        $id = $this->as($this->patientUser)->postJson(self::PATH."/slots/{$first}/book", ['reason' => 'cough'])->assertCreated()->json('id');

        $this->as($this->patientUser)->getJson(self::PATH."/my/appointments/{$id}")->assertOk()
            ->assertJsonPath('reason', 'cough')->assertJsonPath('version', 1)->assertJsonPath('professionalId', $this->doctorId);
        // Another person's appointment is not found, so its existence is not revealed.
        $this->as($this->rival)->getJson(self::PATH."/my/appointments/{$id}")->assertNotFound();

        $this->as($this->patientUser)->patchJson(self::PATH."/my/appointments/{$id}", ['version' => 1, 'reason' => 'dry cough', 'visitType' => 'follow_up'])
            ->assertOk()->assertJsonPath('reason', 'dry cough')->assertJsonPath('visitType', 'follow_up')->assertJsonPath('version', 2);
        // A stale copy is refused rather than overwriting the newer change.
        $this->as($this->patientUser)->patchJson(self::PATH."/my/appointments/{$id}", ['version' => 1, 'reason' => 'x'])->assertConflict();

        $moved = $this->as($this->patientUser)->postJson(self::PATH."/my/appointments/{$id}/reschedule", ['version' => 2, 'slotId' => $second])
            ->assertCreated()->assertJsonPath('status', 'confirmed')->assertJsonPath('rescheduledFromId', $id)
            ->assertJsonPath('reason', 'dry cough')->json('id');

        $this->assertDatabaseHas('appointments', ['id' => $id, 'status' => 'cancelled', 'cancel_reason_code' => 'rescheduled']);
        $this->assertSame(0, (int) DB::table('schedule_slots')->where('id', $first)->value('booked_count'));
        $this->assertSame(1, (int) DB::table('schedule_slots')->where('id', $second)->value('booked_count'));
        $this->assertContains('appointment.patient_rescheduled', $this->keysFor($this->doctor));

        $this->as($this->patientUser)->getJson(self::PATH.'/my/appointments?when=upcoming')->assertOk()
            ->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.id', $moved);
        $this->as($this->patientUser)->getJson(self::PATH.'/my/appointments?when=past')->assertOk()
            ->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.id', $id);

        // The old one is closed, so it cannot be moved again; cancelling the new one tells the doctor.
        $this->as($this->patientUser)->postJson(self::PATH."/my/appointments/{$id}/reschedule", ['version' => 3, 'slotId' => $first])->assertConflict();
        $this->as($this->patientUser)->postJson(self::PATH."/my/appointments/{$moved}/cancel", [])->assertOk();
        $this->assertContains('appointment.patient_cancelled', $this->keysFor($this->doctor));
    }

    public function test_a_patient_cannot_move_to_another_professional_or_after_the_start(): void
    {
        [$first] = $this->openSlots('automatic');
        [$elsewhere] = $this->openSlots('automatic', $this->rival, $this->rivalWorkspace);
        $id = $this->as($this->patientUser)->postJson(self::PATH."/slots/{$first}/book", [])->assertCreated()->json('id');

        $this->as($this->patientUser)->postJson(self::PATH."/my/appointments/{$id}/reschedule", ['version' => 1, 'slotId' => $elsewhere])->assertUnprocessable();
        $this->assertDatabaseHas('appointments', ['id' => $id, 'status' => 'confirmed']);

        $this->travelTo($this->sunday->copy()->setTime(17, 5));
        $this->as($this->patientUser)->patchJson(self::PATH."/my/appointments/{$id}", ['version' => 1, 'reason' => 'late'])->assertConflict();
    }

    public function test_a_provider_answers_a_request_and_closes_the_visit(): void
    {
        [$first, $second, $third] = $this->openSlots('approval');
        $declined = $this->as($this->patientUser)->postJson(self::PATH."/slots/{$first}/book", [])->assertCreated()->json('id');

        // A request from an approval plan is what the provider's request list shows.
        $this->as($this->doctor)->getJson(self::PATH.'/appointments?'.http_build_query($this->scope + ['status' => 'pending,requested']))
            ->assertOk()->assertJsonPath('data.0.id', $declined)->assertJsonPath('data.0.slotId', $first)
            ->assertJsonPath('data.0.professionalId', $this->doctorId);
        $this->as($this->doctor)->getJson(self::PATH.'/appointments?'.http_build_query($this->scope + ['status' => 'pending,bogus']))
            ->assertUnprocessable();

        $this->as($this->doctor)->postJson(self::PATH."/appointments/{$declined}/decline", $this->scope + ['version' => 1])->assertOk()->assertJsonPath('status', 'declined');
        $this->assertSame(0, (int) DB::table('schedule_slots')->where('id', $first)->value('booked_count'));
        $this->assertContains('appointment.declined', $this->keysFor($this->patientUser));
        $this->as($this->doctor)->postJson(self::PATH."/appointments/{$declined}/confirm", $this->scope + ['version' => 2])->assertConflict();

        $id = $this->as($this->patientUser)->postJson(self::PATH."/slots/{$second}/book", [])->assertCreated()->json('id');
        $this->as($this->doctor)->postJson(self::PATH."/appointments/{$id}/confirm", $this->scope + ['version' => 1])->assertOk()->assertJsonPath('status', 'confirmed');
        // Closing a visit that has not started is refused.
        $this->as($this->doctor)->postJson(self::PATH."/appointments/{$id}/complete", $this->scope + ['version' => 2])->assertConflict();

        // The provider moves it to another open time; it stays confirmed and the patient is told.
        $moved = $this->as($this->doctor)->postJson(self::PATH."/appointments/{$id}/reschedule", $this->scope + ['slotId' => $third, 'version' => 2])
            ->assertCreated()->assertJsonPath('status', 'confirmed')->json('id');
        $this->assertDatabaseHas('appointments', ['id' => $id, 'status' => 'cancelled', 'cancel_reason_code' => 'rescheduled']);
        $this->assertContains('appointment.rescheduled', $this->keysFor($this->patientUser));

        // Someone from another workspace cannot act on it.
        $this->as($this->rival)->postJson(self::PATH."/appointments/{$moved}/check-in", ['workspaceId' => $this->rivalWorkspace, 'version' => 1])->assertNotFound();

        $this->travelTo($this->sunday->copy()->setTime(18, 5));
        $this->as($this->doctor)->postJson(self::PATH."/appointments/{$moved}/check-in", $this->scope + ['version' => 1])->assertOk()->assertJsonPath('status', 'checked_in');
        $this->as($this->doctor)->postJson(self::PATH."/appointments/{$moved}/no-show", $this->scope + ['version' => 2])->assertConflict();
        $this->as($this->doctor)->postJson(self::PATH."/appointments/{$moved}/complete", $this->scope + ['version' => 2])->assertOk()->assertJsonPath('status', 'completed');
        $this->as($this->doctor)->postJson(self::PATH."/appointments/{$moved}/cancel", $this->scope + ['version' => 3])->assertConflict();
    }

    public function test_a_confirmed_patient_who_does_not_come_is_marked_no_show(): void
    {
        [$first] = $this->openSlots('automatic');
        $id = $this->as($this->patientUser)->postJson(self::PATH."/slots/{$first}/book", [])->assertCreated()->json('id');

        $this->as($this->doctor)->postJson(self::PATH."/appointments/{$id}/no-show", $this->scope + ['version' => 1])->assertConflict();
        $this->travelTo($this->sunday->copy()->setTime(18, 30));
        $this->as($this->doctor)->postJson(self::PATH."/appointments/{$id}/no-show", $this->scope + ['version' => 1])->assertOk()->assertJsonPath('status', 'no_show');
    }

    public function test_only_staff_with_operations_read_see_every_workspace(): void
    {
        [$first] = $this->openSlots('automatic');
        $id = $this->as($this->patientUser)->postJson(self::PATH."/slots/{$first}/book", ['reason' => 'private detail'])->assertCreated()->json('id');

        $row = $this->as($this->admin)->getJson(self::PATH.'/platform/appointments')->assertOk()
            ->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.id', $id)->json('data.0');
        // Staff see status and timing, never the reason or who the patient is.
        $this->assertArrayNotHasKey('reason', $row);
        $this->assertArrayNotHasKey('patientId', $row);
        $this->as($this->admin)->getJson(self::PATH.'/platform/bookings')->assertOk();

        $reviewer = User::factory()->create();
        $reviewer->roles()->attach(Role::query()->where('code', 'platform_reviewer')->firstOrFail());
        $this->as($reviewer)->getJson(self::PATH.'/platform/appointments')->assertForbidden();
        $this->as($this->doctor)->getJson(self::PATH.'/platform/appointments')->assertForbidden();
        $this->as($this->doctor)->getJson(self::PATH.'/platform/bookings')->assertForbidden();
    }

    /**
     * Three half-hour slots on Sunday from 17:00 in Dhaka, for one professional.
     *
     * @return list<string>
     */
    private function openSlots(string $bookingMode, ?User $doctor = null, ?string $workspace = null): array
    {
        $doctor ??= $this->doctor;
        $scope = ['workspaceId' => $workspace ?? $this->workspace];
        $plan = $this->as($doctor)->postJson(self::PATH.'/schedule-plans', $scope + [
            'visitMode' => 'in_person', 'slotMinutes' => 30, 'bookingMode' => $bookingMode,
        ])->assertCreated()->json('id');
        $this->as($doctor)->postJson(self::PATH."/schedule-plans/{$plan}/rules", $scope + [
            'weekday' => 0, 'startsAt' => '17:00', 'endsAt' => '18:30', 'capacity' => 1, 'validFrom' => '2026-01-01',
        ])->assertCreated();
        $this->as($doctor)->postJson(self::PATH."/schedule-plans/{$plan}/generate", $scope + [
            'from' => $this->sunday->toDateString(), 'to' => $this->sunday->toDateString(),
        ])->assertOk()->assertJsonPath('created', 3);

        $professional = $doctor->is($this->doctor) ? $this->doctorId : $this->rivalId;

        return array_column($this->getJson(self::PATH."/discovery/slots?professionalId={$professional}&date=".$this->sunday->toDateString())
            ->assertOk()->json('data'), 'id');
    }

    /** @return list<string> */
    private function keysFor(User $user): array
    {
        return array_values(Notification::query()->where('user_id', $user->id)->toBase()->pluck('template_key')->all());
    }
}
