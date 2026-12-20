<?php

declare(strict_types=1);

namespace Tests\Feature\Scheduling;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

/**
 * The slot path a patient uses: generate a week from a weekly plan, take a time,
 * then let it go again.
 *
 * Every provider route carries `workspaceId`, because ProviderCare validates it and
 * refuses to act in a workspace the user does not belong to.
 */
final class SlotBookingTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    private const PATH = '/api/v1';

    public function test_a_plan_generates_slots_that_a_patient_can_take_and_release(): void
    {
        $this->createCareScenario();
        $scope = ['workspaceId' => $this->workspace];

        $plan = $this->as($this->doctor)->postJson(self::PATH.'/schedule-plans', $scope + [
            'visitMode' => 'in_person', 'slotMinutes' => 15, 'bookingMode' => 'automatic', 'feeMinor' => 80000,
        ])->assertCreated()->json('id');

        // Sunday 17:00-18:00 in Dhaka is four quarter-hour slots.
        $this->as($this->doctor)->postJson(self::PATH."/schedule-plans/{$plan}/rules", $scope + [
            'weekday' => 0, 'startsAt' => '17:00', 'endsAt' => '18:00',
            'capacity' => 1, 'validFrom' => '2026-01-01',
        ])->assertCreated();

        $sunday = Carbon::parse('next sunday', 'Asia/Dhaka');
        $window = $scope + ['from' => $sunday->toDateString(), 'to' => $sunday->copy()->addDays(6)->toDateString()];
        $this->as($this->doctor)->postJson(self::PATH."/schedule-plans/{$plan}/generate", $window)
            ->assertOk()->assertJsonPath('created', 4);
        // Generating again must not duplicate what already exists.
        $this->as($this->doctor)->postJson(self::PATH."/schedule-plans/{$plan}/generate", $window)
            ->assertOk()->assertJsonPath('created', 0);

        // A visitor sees the open times without signing in.
        $slots = $this->getJson(self::PATH."/discovery/slots?professionalId={$this->doctorId}&date=".$sunday->toDateString())
            ->assertOk()->json('data');
        $this->assertCount(4, $slots);
        $this->assertSame(80000, $slots[0]['feeMinor']);
        $this->assertSame(1, $slots[0]['available']);

        // The patient takes one, and the professional is told. An automatic plan answers confirmed.
        $booking = $this->as($this->patientUser)
            ->postJson(self::PATH."/slots/{$slots[0]['id']}/book", ['reason' => 'chest pain'])
            ->assertCreated()->assertJsonPath('status', 'confirmed')->json('id');
        $this->assertDatabaseHas('appointments', [
            'id' => $booking, 'patient_id' => $this->patient, 'slot_id' => $slots[0]['id'],
            'status' => 'confirmed', 'serial_number' => 1, 'visit_mode' => 'in_person',
        ]);

        // The slot now shows no room, so nobody else can take the same place.
        $this->getJson(self::PATH."/discovery/slots?professionalId={$this->doctorId}&date=".$sunday->toDateString())
            ->assertOk()->assertJsonPath('data.0.available', 0);
        // A signed-in user with no patient record of their own cannot book at all.
        $this->as($this->rival)->postJson(self::PATH."/slots/{$slots[0]['id']}/book", [])->assertNotFound();

        $this->as($this->patientUser)->getJson(self::PATH.'/my/appointments')->assertOk()
            ->assertJsonPath('data.0.id', $booking)
            ->assertJsonPath('data.0.professionalName', 'Dr. Max Member');

        // Letting go gives the place back.
        $this->as($this->patientUser)->postJson(self::PATH."/my/appointments/{$booking}/cancel", ['reasonCode' => 'changed_mind'])
            ->assertOk()->assertJsonPath('status', 'cancelled');
        $this->assertDatabaseHas('appointments', ['id' => $booking, 'status' => 'cancelled', 'cancel_reason_code' => 'changed_mind']);
        $this->assertSame(0, (int) DB::table('schedule_slots')->where('id', $slots[0]['id'])->value('booked_count'));
        $this->as($this->patientUser)->postJson(self::PATH."/my/appointments/{$booking}/cancel", [])->assertConflict();
    }

    public function test_a_full_slot_refuses_a_second_patient(): void
    {
        $this->createCareScenario();
        $scope = ['workspaceId' => $this->workspace];
        $plan = $this->as($this->doctor)->postJson(self::PATH.'/schedule-plans', $scope + ['visitMode' => 'in_person'])
            ->assertCreated()->json('id');
        $this->as($this->doctor)->postJson(self::PATH."/schedule-plans/{$plan}/rules", $scope + [
            'weekday' => 0, 'startsAt' => '17:00', 'endsAt' => '17:15', 'capacity' => 1, 'validFrom' => '2026-01-01',
        ])->assertCreated();

        $sunday = Carbon::parse('next sunday', 'Asia/Dhaka');
        $this->as($this->doctor)->postJson(self::PATH."/schedule-plans/{$plan}/generate", $scope + [
            'from' => $sunday->toDateString(), 'to' => $sunday->toDateString(),
        ])->assertOk()->assertJsonPath('created', 1);

        $slot = $this->getJson(self::PATH."/discovery/slots?professionalId={$this->doctorId}&date=".$sunday->toDateString())
            ->assertOk()->json('data.0.id');
        $this->as($this->patientUser)->postJson(self::PATH."/slots/{$slot}/book", [])->assertCreated();

        // A second, separate patient tries the same time and is refused: capacity is one.
        $other = User::factory()->create(['name' => 'Sana Second']);
        $this->as($other)->postJson('/api/v1/patients',
            ['displayName' => 'Second Patient', 'birthDate' => '1991-01-01', 'administrativeGender' => 'male'])->assertCreated();
        $this->as($other)->postJson(self::PATH."/slots/{$slot}/book", [])->assertConflict();
        $this->assertDatabaseCount('appointments', 1);
    }

    public function test_a_professional_cannot_be_booked_twice_at_the_same_time_by_overlapping_plans(): void
    {
        $this->createCareScenario();
        $scope = ['workspaceId' => $this->workspace];
        [$inPerson, $video] = $this->overlappingPlans($scope);
        $sunday = Carbon::parse('next sunday', 'Asia/Dhaka')->toDateString();
        $this->as($this->doctor)->postJson(self::PATH."/schedule-plans/{$inPerson}/generate", $scope + ['from' => $sunday, 'to' => $sunday])
            ->assertOk()->assertJsonPath('created', 2);
        $this->as($this->doctor)->postJson(self::PATH."/schedule-plans/{$video}/generate", $scope + ['from' => $sunday, 'to' => $sunday])
            ->assertOk()->assertJsonPath('created', 3);

        // The second in-person slot is 17:15-17:30 Dhaka; the video plan has 17:00-17:20, 17:20-17:40 and 17:40-18:00.
        $bookedSlot = (string) DB::table('schedule_slots')->where('schedule_id', $inPerson)->orderBy('starts_at')->skip(1)->value('id');
        $videoSlots = DB::table('schedule_slots')->where('schedule_id', $video)->orderBy('starts_at')->pluck('id')->all();
        $id = $this->as($this->patientUser)->postJson(self::PATH."/slots/{$bookedSlot}/book", [])->assertCreated()->json('id');

        // Both video times that overlap the booked window are refused, even for the same patient.
        $this->as($this->patientUser)->postJson(self::PATH."/slots/{$videoSlots[0]}/book", [])->assertConflict();
        $this->as($this->patientUser)->postJson(self::PATH."/slots/{$videoSlots[1]}/book", [])->assertConflict();
        // The next time of the video plan does not overlap and is still bookable.
        $this->as($this->patientUser)->postJson(self::PATH."/slots/{$videoSlots[2]}/book", [])->assertCreated();

        // Giving the booked time back frees the overlapping video slot as well.
        $this->as($this->patientUser)->postJson(self::PATH."/my/appointments/{$id}/cancel", [])->assertOk();
        $this->as($this->patientUser)->postJson(self::PATH."/slots/{$videoSlots[1]}/book", [])->assertCreated();
    }

    public function test_a_capacity_slot_takes_several_patients_and_then_refuses_a_crowd(): void
    {
        $this->createCareScenario();
        $scope = ['workspaceId' => $this->workspace];
        $plan = $this->as($this->doctor)->postJson(self::PATH.'/schedule-plans', $scope + ['visitMode' => 'in_person'])
            ->assertCreated()->json('id');
        $this->as($this->doctor)->postJson(self::PATH."/schedule-plans/{$plan}/rules", $scope + [
            'weekday' => 0, 'startsAt' => '17:00', 'endsAt' => '17:15', 'capacity' => 2, 'validFrom' => '2026-01-01',
        ])->assertCreated();
        $sunday = Carbon::parse('next sunday', 'Asia/Dhaka')->toDateString();
        $this->as($this->doctor)->postJson(self::PATH."/schedule-plans/{$plan}/generate", $scope + ['from' => $sunday, 'to' => $sunday])
            ->assertOk()->assertJsonPath('created', 1);
        $slot = (string) DB::table('schedule_slots')->where('schedule_id', $plan)->value('id');

        $this->as($this->patientUser)->postJson(self::PATH."/slots/{$slot}/book", [])->assertCreated();
        $this->as($this->newPatient('Sana Second'))->postJson(self::PATH."/slots/{$slot}/book", [])->assertCreated();
        $this->assertSame([1, 2], DB::table('appointments')->where('slot_id', $slot)->orderBy('serial_number')->pluck('serial_number')->all());

        // Capacity is two: the session takes no third patient.
        $this->as($this->newPatient('Tania Third'))->postJson(self::PATH."/slots/{$slot}/book", [])->assertConflict();
        $this->assertDatabaseCount('appointments', 2);
    }

    public function test_rescheduling_to_an_overlapping_slot_of_the_same_professional_keeps_the_old_time(): void
    {
        $this->createCareScenario();
        $scope = ['workspaceId' => $this->workspace];
        [$inPerson, $video] = $this->overlappingPlans($scope);
        $sunday = Carbon::parse('next sunday', 'Asia/Dhaka')->toDateString();
        foreach ([$inPerson, $video] as $plan) {
            $this->as($this->doctor)->postJson(self::PATH."/schedule-plans/{$plan}/generate", $scope + ['from' => $sunday, 'to' => $sunday])->assertOk();
        }
        $from = (string) DB::table('schedule_slots')->where('schedule_id', $inPerson)->orderBy('starts_at')->skip(1)->value('id');
        $to = (string) DB::table('schedule_slots')->where('schedule_id', $video)->orderBy('starts_at')->skip(1)->value('id');
        $id = $this->as($this->patientUser)->postJson(self::PATH."/slots/{$from}/book", [])->assertCreated()->json('id');

        // 17:15-17:30 in person moves to 17:20-17:40 by video: the appointment being moved is not its own blocker.
        $moved = $this->as($this->patientUser)->postJson(self::PATH."/my/appointments/{$id}/reschedule", ['version' => 1, 'slotId' => $to])
            ->assertCreated()->assertJsonPath('status', 'confirmed')->json('id');

        $this->assertNotSame($id, $moved);
        $this->assertDatabaseHas('appointments', ['id' => $id, 'status' => 'cancelled', 'cancel_reason_code' => 'rescheduled']);
        $this->assertDatabaseHas('appointments', ['id' => $moved, 'slot_id' => $to, 'rescheduled_from_id' => $id]);
        $this->assertSame(0, (int) DB::table('schedule_slots')->where('id', $from)->value('booked_count'));
        $this->assertSame(1, (int) DB::table('schedule_slots')->where('id', $to)->value('booked_count'));
    }

    public function test_an_approval_plan_leaves_the_booking_requested(): void
    {
        $this->createCareScenario();
        $scope = ['workspaceId' => $this->workspace];
        $plan = $this->as($this->doctor)->postJson(self::PATH.'/schedule-plans', $scope + [
            'visitMode' => 'video', 'bookingMode' => 'approval',
        ])->assertCreated()->json('id');
        $this->as($this->doctor)->postJson(self::PATH."/schedule-plans/{$plan}/rules", $scope + [
            'weekday' => 0, 'startsAt' => '10:00', 'endsAt' => '10:30', 'validFrom' => '2026-01-01',
        ])->assertCreated();

        $sunday = Carbon::parse('next sunday', 'Asia/Dhaka');
        $this->as($this->doctor)->postJson(self::PATH."/schedule-plans/{$plan}/generate", $scope + [
            'from' => $sunday->toDateString(), 'to' => $sunday->toDateString(),
        ])->assertOk()->assertJsonPath('created', 2);

        $slot = $this->getJson(self::PATH."/discovery/slots?professionalId={$this->doctorId}&date=".$sunday->toDateString())
            ->assertOk()->json('data.0.id');
        $id = $this->as($this->patientUser)->postJson(self::PATH."/slots/{$slot}/book", [])
            ->assertCreated()->assertJsonPath('status', 'requested')->json('id');
        $this->assertDatabaseHas('appointments', ['id' => $id, 'status' => 'requested', 'visit_mode' => 'video']);
    }

    public function test_a_closed_exception_removes_the_times_it_covers(): void
    {
        $this->createCareScenario();
        $scope = ['workspaceId' => $this->workspace];
        $plan = $this->as($this->doctor)->postJson(self::PATH.'/schedule-plans', $scope + ['visitMode' => 'in_person'])
            ->assertCreated()->json('id');
        $this->as($this->doctor)->postJson(self::PATH."/schedule-plans/{$plan}/rules", $scope + [
            'weekday' => 0, 'startsAt' => '17:00', 'endsAt' => '18:00', 'validFrom' => '2026-01-01',
        ])->assertCreated();

        $sunday = Carbon::parse('next sunday', 'Asia/Dhaka');
        // 17:30-17:45 Dhaka cuts exactly one of the four slots.
        $this->as($this->doctor)->postJson(self::PATH."/schedule-plans/{$plan}/exceptions", $scope + [
            'startsAt' => $sunday->copy()->setTime(17, 30)->utc()->toIso8601ZuluString(),
            'endsAt' => $sunday->copy()->setTime(17, 45)->utc()->toIso8601ZuluString(),
            'type' => 'closed', 'reasonCode' => 'holiday',
        ])->assertCreated();

        $this->as($this->doctor)->postJson(self::PATH."/schedule-plans/{$plan}/generate", $scope + [
            'from' => $sunday->toDateString(), 'to' => $sunday->toDateString(),
        ])->assertOk()->assertJsonPath('created', 3);
    }

    public function test_a_provider_cannot_touch_another_providers_plan(): void
    {
        $this->createCareScenario();
        $scope = ['workspaceId' => $this->workspace];
        $plan = $this->as($this->doctor)->postJson(self::PATH.'/schedule-plans', $scope + ['visitMode' => 'in_person'])
            ->assertCreated()->json('id');

        // The rival names the doctor's workspace, and is refused for not belonging to it.
        $this->as($this->rival)->postJson(self::PATH."/schedule-plans/{$plan}/rules", $scope + [
            'weekday' => 1, 'startsAt' => '09:00', 'endsAt' => '10:00', 'validFrom' => '2026-01-01',
        ])->assertForbidden();
        $this->as($this->rival)->postJson(self::PATH."/schedule-plans/{$plan}/generate", $scope + [
            'from' => '2026-12-20', 'to' => '2026-12-21',
        ])->assertForbidden();
        $this->as($this->outsider)->postJson(self::PATH.'/schedule-plans', $scope + ['visitMode' => 'in_person'])->assertForbidden();
    }

    public function test_unpublished_professionals_expose_no_times(): void
    {
        $this->createCareScenario();
        DB::table('professionals')->where('id', $this->doctorId)->update(['publication_status' => 'draft']);
        $this->getJson(self::PATH."/discovery/slots?professionalId={$this->doctorId}")->assertNotFound();
    }

    public function test_a_first_booking_reaches_the_doctor_without_sharing_the_record(): void
    {
        $this->createCareScenario();
        // No connection beforehand: this patient has never dealt with the clinic.
        [, $slot] = $this->planWithSlot();
        $id = $this->as($this->patientUser)->postJson(self::PATH."/slots/{$slot}/book", [])->assertCreated()->json('id');

        $this->as($this->doctor)->getJson(self::PATH.'/appointments?workspaceId='.$this->workspace)
            ->assertOk()->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.id', $id);
        $this->assertDatabaseHas('patient_connections', [
            'patient_id' => $this->patient, 'workspace_id' => $this->workspace, 'status' => 'accepted',
        ]);
        $this->assertDatabaseHas('audit_events', ['action' => 'connection.accept']);
        // The connection shares the name only; the health record still needs consent.
        $this->assertDatabaseEmpty('consent_grants');

        // A second booking reuses the same connection.
        $second = DB::table('schedule_slots')->where('id', '!=', $slot)->value('id');
        $this->as($this->patientUser)->postJson(self::PATH."/slots/{$second}/book", [])->assertCreated();
        $this->assertSame(1, DB::table('patient_connections')->where('patient_id', $this->patient)->count());
    }

    public function test_ticking_share_my_record_grants_the_clinic_read_consent(): void
    {
        $this->createCareScenario();
        [, $slot] = $this->planWithSlot();
        $this->as($this->patientUser)->postJson(self::PATH."/slots/{$slot}/book", ['shareRecord' => true])
            ->assertCreated()->assertJsonPath('recordSharing', 'granted');

        $consent = DB::table('consent_grants')->sole();
        $this->assertSame($this->patient, $consent->patient_id);
        $this->assertSame($this->workspace, $consent->recipient_workspace_id);
        $this->assertSame('treatment', $consent->purpose);
        $this->assertSame('active', $consent->status);
        // Read only, every kind of record, ending 90 days after the visit.
        $this->assertSame(['read'], DB::table('consent_scopes')->where('consent_id', $consent->id)->distinct()->pluck('action')->all());
        $this->assertSame(count(ClinicalRecordKind::cases()),
            DB::table('consent_scopes')->where('consent_id', $consent->id)->count());
        $visit = Carbon::parse(DB::table('schedule_slots')->where('id', $slot)->value('starts_at'));
        $this->assertSame($visit->addDays(90)->toDateString(), Carbon::parse($consent->valid_until)->toDateString());
        $this->assertDatabaseHas('audit_events', ['action' => 'consent.grant', 'target_id' => $consent->id]);

        // The patient sees it on their consent list and can revoke it like any other.
        $this->as($this->patientUser)->postJson(self::PATH."/consents/{$consent->id}/revoke", ['reasonCode' => 'user_request'])->assertOk();

        // Booking again with the box ticked makes a fresh share; a live one is never duplicated.
        $second = DB::table('schedule_slots')->where('id', '!=', $slot)->value('id');
        $this->as($this->patientUser)->postJson(self::PATH."/slots/{$second}/book", ['shareRecord' => true])
            ->assertCreated()->assertJsonPath('recordSharing', 'granted');
        $this->assertSame(1, DB::table('consent_grants')->where('status', 'active')->count());
    }

    public function test_a_full_live_share_is_reused_and_a_narrower_one_is_left_unchanged(): void
    {
        $this->createCareScenario();
        [, $slot] = $this->planWithSlot();
        $visit = Carbon::parse(DB::table('schedule_slots')->where('id', $slot)->value('starts_at'));

        // A consent covering every record kind through the end of the booking share is reused as it is.
        $full = $this->grant(
            array_map(fn (ClinicalRecordKind $kind): array => ['recordKind' => $kind->value, 'action' => 'read'], ClinicalRecordKind::cases()),
            ['validUntil' => $visit->copy()->addDays(90)->utc()->toIso8601ZuluString()],
        )->assertCreated()->json('id');
        $this->as($this->patientUser)->postJson(self::PATH."/slots/{$slot}/book", ['shareRecord' => true])
            ->assertCreated()->assertJsonPath('recordSharing', 'already_shared');
        $this->assertDatabaseCount('consent_grants', 1);

        // A narrower consent (one record kind, and ending sooner) is kept untouched: booking still works,
        // but it never claims the clinic can read the whole record.
        $this->as($this->patientUser)->postJson(self::PATH."/consents/{$full}/revoke", ['reasonCode' => 'user_request'])->assertOk();
        $narrow = $this->grant([['recordKind' => 'observation', 'action' => 'read']])->assertCreated()->json('id');
        $second = (string) DB::table('schedule_slots')->where('id', '!=', $slot)->value('id');
        $this->as($this->patientUser)->postJson(self::PATH."/slots/{$second}/book", ['shareRecord' => true])
            ->assertCreated()->assertJsonPath('recordSharing', 'existing_limited');
        $this->assertSame($narrow, DB::table('consent_grants')->where('status', 'active')->value('id'));
        $this->assertSame(1, DB::table('consent_scopes')->where('consent_id', $narrow)->count());
    }

    public function test_an_unticked_box_shares_nothing(): void
    {
        $this->createCareScenario();
        [, $slot] = $this->planWithSlot();
        $this->as($this->patientUser)->postJson(self::PATH."/slots/{$slot}/book", ['shareRecord' => false])
            ->assertCreated()->assertJsonPath('recordSharing', 'not_requested');
        $this->assertDatabaseEmpty('consent_grants');
        $this->as($this->patientUser)->postJson(self::PATH."/slots/{$slot}/book", ['shareRecord' => 'yes please'])->assertUnprocessable();
    }

    public function test_booking_accepts_a_waiting_connection_request(): void
    {
        $this->createCareScenario();
        $request = $this->as($this->patientUser)->postJson(self::PATH.'/patient-connections',
            ['patientId' => $this->patient, 'workspaceId' => $this->workspace])->assertCreated()->json('id');
        [, $slot] = $this->planWithSlot();
        $this->as($this->patientUser)->postJson(self::PATH."/slots/{$slot}/book", [])->assertCreated();

        $this->assertDatabaseHas('patient_connections', ['id' => $request, 'status' => 'accepted']);
        $this->assertSame(1, DB::table('patient_connections')->where('patient_id', $this->patient)->count());
    }

    public function test_the_provider_confirms_a_booking_that_needed_approval(): void
    {
        $this->createCareScenario();
        $this->connect();
        $scope = ['workspaceId' => $this->workspace];
        [, $slot] = $this->planWithSlot(['bookingMode' => 'approval']);
        $id = $this->as($this->patientUser)->postJson(self::PATH."/slots/{$slot}/book", [])->assertCreated()->json('id');

        $this->as($this->doctor)->getJson(self::PATH.'/appointments?status=requested&workspaceId='.$this->workspace)
            ->assertOk()->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.id', $id);
        $this->as($this->doctor)->getJson(self::PATH.'/dashboards/workspace?workspaceId='.$this->workspace)
            ->assertOk()->assertJsonPath('pending', 1);

        $this->as($this->doctor)->postJson(self::PATH."/appointments/{$id}/confirm", $scope + ['version' => 1])
            ->assertOk()->assertJsonPath('status', 'confirmed');
    }

    public function test_a_provider_cancel_gives_the_place_back_without_freeing_the_plan(): void
    {
        $this->createCareScenario();
        $this->connect();
        $scope = ['workspaceId' => $this->workspace];
        [$plan, $slot] = $this->planWithSlot();
        $id = $this->as($this->patientUser)->postJson(self::PATH."/slots/{$slot}/book", [])->assertCreated()->json('id');

        $this->as($this->doctor)->postJson(self::PATH."/appointments/{$id}/cancel", $scope + ['version' => 1])
            ->assertOk()->assertJsonPath('status', 'cancelled');

        $this->assertSame(0, (int) DB::table('schedule_slots')->where('id', $slot)->value('booked_count'));
        $this->assertNotNull(DB::table('appointments')->where('id', $id)->value('cancelled_at'));
        // The plan's placeholder never becomes a one-off free time.
        $this->assertFalse((bool) DB::table('schedules')->where('id', $plan)->value('available'));
        $this->as($this->doctor)->getJson(self::PATH.'/schedules?workspaceId='.$this->workspace)
            ->assertOk()->assertJsonPath('meta.total', 0);
        // The freed slot is what the directory now offers.
        $startsAt = DB::table('schedule_slots')->where('id', $slot)->value('starts_at');
        $this->getJson(self::PATH.'/discovery/professionals')->assertOk()
            ->assertJsonPath('data.0.nextAvailableAt', Carbon::parse($startsAt)->utc()->toIso8601ZuluString());
    }

    public function test_a_provider_moves_a_slot_booking_to_a_one_off_time(): void
    {
        $this->createCareScenario();
        $this->connect();
        $scope = ['workspaceId' => $this->workspace];
        [, $slot] = $this->planWithSlot();
        $id = $this->as($this->patientUser)->postJson(self::PATH."/slots/{$slot}/book", [])->assertCreated()->json('id');

        $time = Carbon::parse('next monday 10:00', 'Asia/Dhaka')->utc();
        $oneOff = $this->as($this->doctor)->postJson(self::PATH.'/schedules', $scope + ['startsAt' => $time->toIso8601ZuluString()])
            ->assertCreated()->json('id');
        $this->as($this->doctor)->postJson(self::PATH."/appointments/{$id}/reschedule", $scope + ['version' => 1, 'scheduleId' => $oneOff])
            ->assertOk()->assertJsonPath('startsAt', $time->toIso8601ZuluString());

        $this->assertDatabaseHas('appointments', ['id' => $id, 'slot_id' => null, 'starts_at' => null, 'schedule_id' => $oneOff]);
        $this->assertSame(0, (int) DB::table('schedule_slots')->where('id', $slot)->value('booked_count'));
    }

    public function test_two_plans_can_be_made_together_and_one_off_times_stay_free(): void
    {
        $this->createCareScenario();
        $scope = ['workspaceId' => $this->workspace];
        $this->as($this->doctor)->postJson(self::PATH.'/schedule-plans', $scope + ['visitMode' => 'in_person'])->assertCreated();
        $this->as($this->doctor)->postJson(self::PATH.'/schedule-plans', $scope + ['visitMode' => 'video'])->assertCreated();
        $this->as($this->doctor)->postJson(self::PATH.'/schedules', $scope + [
            'startsAt' => now()->addDay()->startOfHour()->toIso8601ZuluString(),
        ])->assertCreated();
        $this->as($this->doctor)->getJson(self::PATH.'/schedule-plans?workspaceId='.$this->workspace)
            ->assertOk()->assertJsonCount(2, 'data');
    }

    public function test_a_plan_only_names_a_place_the_provider_practises_in(): void
    {
        $this->createCareScenario();
        $scope = ['workspaceId' => $this->workspace];
        $theirs = $this->facilityOf($this->rivalWorkspace);
        $this->as($this->doctor)->postJson(self::PATH.'/schedule-plans', $scope + ['visitMode' => 'in_person', 'facilityId' => $theirs])
            ->assertUnprocessable();

        $ours = $this->facilityOf($this->workspace);
        $plan = $this->as($this->doctor)->postJson(self::PATH.'/schedule-plans', $scope + ['visitMode' => 'in_person', 'facilityId' => $ours])
            ->assertCreated()->json('id');
        $this->assertDatabaseHas('schedules', ['id' => $plan, 'facility_id' => $ours]);
    }

    public function test_a_day_off_added_later_closes_the_slots_already_made(): void
    {
        $this->createCareScenario();
        $scope = ['workspaceId' => $this->workspace];
        [$plan, $slot] = $this->planWithSlot();
        $this->as($this->patientUser)->postJson(self::PATH."/slots/{$slot}/book", [])->assertCreated();
        $sunday = Carbon::parse('next sunday', 'Asia/Dhaka');

        $this->as($this->doctor)->postJson(self::PATH."/schedule-plans/{$plan}/exceptions", $scope + [
            'startsAt' => $sunday->copy()->setTime(0, 0)->utc()->toIso8601ZuluString(),
            'endsAt' => $sunday->copy()->addDay()->setTime(0, 0)->utc()->toIso8601ZuluString(),
            'type' => 'closed',
        ])->assertCreated()->assertJsonPath('blockedSlots', 2)->assertJsonPath('affectedAppointments', 1);

        $this->getJson(self::PATH."/discovery/slots?professionalId={$this->doctorId}&date=".$sunday->toDateString())
            ->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_a_withdrawn_professional_cannot_be_booked_by_slot_id(): void
    {
        $this->createCareScenario();
        [, $slot] = $this->planWithSlot();
        DB::table('professionals')->where('id', $this->doctorId)->update(['publication_status' => 'draft']);
        $this->as($this->patientUser)->postJson(self::PATH."/slots/{$slot}/book", [])->assertNotFound();
        $this->assertDatabaseEmpty('appointments');
    }

    public function test_a_patient_cannot_cancel_once_the_visit_has_started(): void
    {
        $this->createCareScenario();
        [, $slot] = $this->planWithSlot();
        $id = $this->as($this->patientUser)->postJson(self::PATH."/slots/{$slot}/book", [])->assertCreated()->json('id');
        $this->travelTo(Carbon::parse(DB::table('schedule_slots')->where('id', $slot)->value('starts_at'))->addMinute());
        $this->as($this->patientUser)->postJson(self::PATH."/my/appointments/{$id}/cancel", [])->assertConflict();
    }

    /**
     * A plan with a Sunday 17:00-17:30 Dhaka rule, generated for next Sunday: two slots.
     *
     * @param  array<string, mixed>  $plan
     * @return array{0: string, 1: string} the plan id and the first slot id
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

    /**
     * Two active plans of the same professional with rules that overlap on next Sunday:
     * in person 17:00-17:30 (15-minute slots) and video 17:00-18:00 (20-minute slots).
     *
     * @param  array<string, mixed>  $scope
     * @return array{0: string, 1: string} the in-person and video plan ids
     */
    private function overlappingPlans(array $scope): array
    {
        $inPerson = $this->as($this->doctor)->postJson(self::PATH.'/schedule-plans', $scope + ['visitMode' => 'in_person'])
            ->assertCreated()->json('id');
        $this->as($this->doctor)->postJson(self::PATH."/schedule-plans/{$inPerson}/rules", $scope + [
            'weekday' => 0, 'startsAt' => '17:00', 'endsAt' => '17:30', 'validFrom' => '2026-01-01',
        ])->assertCreated();
        $video = $this->as($this->doctor)->postJson(self::PATH.'/schedule-plans', $scope + ['visitMode' => 'video', 'slotMinutes' => 20])
            ->assertCreated()->json('id');
        $this->as($this->doctor)->postJson(self::PATH."/schedule-plans/{$video}/rules", $scope + [
            'weekday' => 0, 'startsAt' => '17:00', 'endsAt' => '18:00', 'validFrom' => '2026-01-01',
        ])->assertCreated();

        return [$inPerson, $video];
    }

    /** A fresh user with an active patient record of their own. */
    private function newPatient(string $name): User
    {
        $user = User::factory()->create(['name' => $name]);
        $this->as($user)->postJson('/api/v1/patients',
            ['displayName' => $name, 'birthDate' => '1991-01-01', 'administrativeGender' => 'male'])->assertCreated();

        return $user;
    }

    /** A facility of the healthcare organization behind a workspace, made on demand. */
    private function facilityOf(string $workspace): string
    {
        $organization = DB::table('workspaces')->where('id', $workspace)->value('organization_id');
        $healthcare = DB::table('healthcare_organizations')->where('organization_id', $organization)->value('id');
        if ($healthcare === null) {
            $healthcare = (string) Str::uuid();
            if ($organization === null) {
                $organization = (string) Str::uuid();
                DB::table('organizations')->insert(['id' => $organization, 'name' => 'Other Clinic', 'slug' => 'other-'.substr($organization, 0, 8),
                    'created_at' => now(), 'updated_at' => now()]);
            }
            DB::table('healthcare_organizations')->insert(['id' => $healthcare, 'organization_id' => $organization,
                'organization_type' => 'clinic', 'created_at' => now(), 'updated_at' => now()]);
        }
        $id = (string) Str::uuid();
        DB::table('healthcare_facilities')->insert(['id' => $id, 'healthcare_organization_id' => $healthcare, 'name' => 'Chamber '.substr($id, 0, 4),
            'slug' => 'chamber-'.substr($id, 0, 8), 'city' => 'Dhaka', 'created_at' => now(), 'updated_at' => now()]);

        return $id;
    }
}
