<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Scheduling\Controllers;

use App\Modules\CareDelivery\Appointments\Services\ProviderCare;
use App\Modules\CareDelivery\Scheduling\Services\SlotGenerationService;
use App\Shared\Http\Timestamp;
use Carbon\CarbonImmutable;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * The provider side of availability: define the weekly plan, then materialise slots.
 *
 * Every route here is scoped by ProviderCare, so the acting professional and
 * workspace come from the session and never from the request body. A rule or
 * exception is only ever written against a plan that provider already owns.
 */
final class SchedulePlanController
{
    public function __construct(private SlotGenerationService $slots) {}

    /** The provider's plans, with their rules and exceptions. */
    public function index(ProviderCare $care): JsonResponse
    {
        return response()->json(['data' => $this->present($care, null)]);
    }

    /** One plan the provider owns, with its rules and exceptions. */
    public function show(ProviderCare $care, string $id): JsonResponse
    {
        $plans = $this->present($care, $id);
        abort_if($plans === [], 404);

        return response()->json($plans[0]);
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function present(ProviderCare $care, ?string $id): array
    {
        $plans = $care->owned('schedules')->where('schedules.is_plan', true)
            ->when($id !== null, fn ($query) => $query->where('schedules.id', $id))
            ->orderBy('schedules.created_at')
            ->select('id', 'version', 'facility_id', 'department_id', 'visit_mode', 'slot_minutes',
                'timezone', 'booking_mode', 'plan_status', 'fee_minor', 'currency')
            ->get();

        $ids = $plans->pluck('id')->all();
        $rules = DB::table('schedule_rules')->whereIn('schedule_id', $ids)->orderBy('weekday')->get()->groupBy('schedule_id');
        $exceptions = DB::table('schedule_exceptions')->whereIn('schedule_id', $ids)->orderBy('starts_at')->get()->groupBy('schedule_id');
        $fees = $this->currentFees($ids);

        return $plans->map(fn ($plan): array => [
            'id' => $plan->id,
            'version' => $plan->version,
            'facilityId' => $plan->facility_id,
            'departmentId' => $plan->department_id,
            'visitMode' => $plan->visit_mode,
            'slotMinutes' => $plan->slot_minutes,
            'timezone' => $plan->timezone,
            'bookingMode' => $plan->booking_mode,
            'status' => $plan->plan_status,
            'feeMinor' => $plan->fee_minor,
            'currency' => $plan->currency,
            // Fees for other visit types; the first visit uses feeMinor above.
            'fees' => $fees[$plan->id] ?? [],
            'rules' => ($rules[$plan->id] ?? collect())->map(fn ($rule): array => [
                'id' => $rule->id,
                'weekday' => $rule->weekday,
                'startsAt' => $rule->starts_at,
                'endsAt' => $rule->ends_at,
                'capacity' => $rule->capacity,
                'validFrom' => $rule->valid_from,
                'validUntil' => $rule->valid_until,
            ])->values()->all(),
            'exceptions' => ($exceptions[$plan->id] ?? collect())->map(fn ($row): array => [
                'id' => $row->id,
                'startsAt' => str_replace(' ', 'T', $row->starts_at).'Z',
                'endsAt' => str_replace(' ', 'T', $row->ends_at).'Z',
                'type' => $row->exception_type,
                'reasonCode' => $row->reason_code,
            ])->values()->all(),
        ])->values()->all();
    }

    /** Creates a plan the provider can hang rules on. */
    public function store(Request $request, ProviderCare $care): JsonResponse
    {
        $data = $request->validate([
            'facilityId' => ['sometimes', 'nullable', 'uuid'],
            'departmentId' => ['sometimes', 'nullable', 'uuid'],
            'visitMode' => ['required', 'in:in_person,video,home'],
            'slotMinutes' => ['sometimes', 'integer', 'min:5', 'max:480'],
            'timezone' => ['sometimes', 'string', 'max:64', 'timezone'],
            'bookingMode' => ['sometimes', 'in:automatic,approval'],
            'feeMinor' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'currency' => ['sometimes', 'string', 'size:3'],
        ]);

        $this->assertOwnPlace($care, $data['facilityId'] ?? null, $data['departmentId'] ?? null);

        $id = $care->create('schedules', [
            // The legacy columns stay satisfied with a placeholder. `is_plan` keeps
            // the one-off code from ever offering, freeing or booking this row, and
            // the placeholder is the creation moment so it is never in the future.
            'starts_at' => now(),
            'available' => false,
            'is_plan' => true,
            'facility_id' => $data['facilityId'] ?? null,
            'department_id' => $data['departmentId'] ?? null,
            'visit_mode' => $data['visitMode'],
            'slot_minutes' => $data['slotMinutes'] ?? 15,
            'timezone' => $data['timezone'] ?? 'Asia/Dhaka',
            'booking_mode' => $data['bookingMode'] ?? 'automatic',
            'plan_status' => 'active',
            'fee_minor' => $data['feeMinor'] ?? null,
            'currency' => $data['currency'] ?? 'BDT',
        ]);

        return response()->json(['id' => $id], 201);
    }

    /** Adds one weekly rule to a plan the provider owns. */
    public function storeRule(Request $request, ProviderCare $care, string $id): JsonResponse
    {
        $this->ownedPlan($care, $id);
        $data = $request->validate([
            'weekday' => ['required', 'integer', 'min:0', 'max:6'],
            'startsAt' => ['required', 'date_format:H:i'],
            'endsAt' => ['required', 'date_format:H:i', 'after:startsAt'],
            'capacity' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'validFrom' => ['required', 'date_format:Y-m-d'],
            'validUntil' => ['sometimes', 'nullable', 'date_format:Y-m-d', 'after_or_equal:validFrom'],
        ]);

        $ruleId = (string) Str::uuid();
        DB::table('schedule_rules')->insert([
            'id' => $ruleId,
            'schedule_id' => $id,
            'weekday' => $data['weekday'],
            'starts_at' => $data['startsAt'].':00',
            'ends_at' => $data['endsAt'].':00',
            'capacity' => $data['capacity'] ?? 1,
            'valid_from' => $data['validFrom'],
            'valid_until' => $data['validUntil'] ?? null,
            'version' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $care->log($ruleId, true);

        return response()->json(['id' => $ruleId], 201);
    }

    /** Adds a day off or extra hours to a plan the provider owns. */
    public function storeException(Request $request, ProviderCare $care, string $id): JsonResponse
    {
        $this->ownedPlan($care, $id);
        $data = $request->validate([
            'startsAt' => ['required', ...Timestamp::RULES],
            'endsAt' => ['required', ...Timestamp::RULES, 'after:startsAt'],
            'type' => ['required', 'in:closed,extra_time'],
            'reasonCode' => ['sometimes', 'nullable', 'string', 'max:64'],
        ]);

        $exceptionId = (string) Str::uuid();
        DB::table('schedule_exceptions')->insert([
            'id' => $exceptionId,
            'schedule_id' => $id,
            'starts_at' => CarbonImmutable::parse($data['startsAt'])->utc(),
            'ends_at' => CarbonImmutable::parse($data['endsAt'])->utc(),
            'exception_type' => $data['type'],
            'reason_code' => $data['reasonCode'] ?? null,
            'created_by' => $request->user()->getKey(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $care->log($exceptionId, true);

        // Slots already generated inside a closed period stop taking bookings. Any
        // appointment already on them stands, and the provider decides about it.
        $blocked = 0;
        $affected = 0;
        if ($data['type'] === 'closed') {
            $covered = DB::table('schedule_slots')->where('schedule_id', $id)
                ->where('starts_at', '<', CarbonImmutable::parse($data['endsAt'])->utc())
                ->where('ends_at', '>', CarbonImmutable::parse($data['startsAt'])->utc());
            $affected = DB::table('appointments')->whereIn('slot_id', (clone $covered)->select('id'))
                ->whereIn('status', ['requested', 'confirmed', 'checked_in'])->count();
            $blocked = (clone $covered)->where('status', 'open')->update([
                'status' => 'blocked', 'updated_at' => now(), 'version' => DB::raw('version + 1'),
            ]);
        }

        return response()->json(['id' => $exceptionId, 'blockedSlots' => $blocked, 'affectedAppointments' => $affected], 201);
    }

    /**
     * Changes where, how and for how much the plan runs. Slots already generated keep
     * their times; the change applies to slots generated from now on and to new bookings.
     */
    public function update(Request $request, ProviderCare $care, string $id): JsonResponse
    {
        $plan = $this->planAt($care, $id, $request);
        abort_if($plan->plan_status === 'ended', 409, 'An ended plan cannot change.');
        $data = $request->validate([
            'version' => ['required', 'integer', 'min:1'],
            'facilityId' => ['sometimes', 'nullable', 'uuid'],
            'departmentId' => ['sometimes', 'nullable', 'uuid'],
            'slotMinutes' => ['sometimes', 'integer', 'min:5', 'max:480'],
            'bookingMode' => ['sometimes', 'in:automatic,approval'],
            'feeMinor' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:100000000'],
        ]);
        $this->assertOwnPlace($care, $data['facilityId'] ?? null, $data['departmentId'] ?? null);
        $columns = ['facilityId' => 'facility_id', 'departmentId' => 'department_id', 'slotMinutes' => 'slot_minutes',
            'bookingMode' => 'booking_mode', 'feeMinor' => 'fee_minor'];
        $changes = [];
        foreach ($columns as $field => $column) {
            if (array_key_exists($field, $data)) {
                $changes[$column] = $data[$field];
            }
        }
        $this->changePlan($care, $plan, $changes);

        return response()->json($this->present($care, $id)[0]);
    }

    /** Stops new bookings for a while: future open slots are blocked. Booked visits stand. */
    public function pause(Request $request, ProviderCare $care, string $id): JsonResponse
    {
        $plan = $this->planAt($care, $id, $request);
        abort_unless($plan->plan_status === 'active', 409, "This cannot be done while it is {$plan->plan_status}.");
        $this->changePlan($care, $plan, ['plan_status' => 'paused']);
        $blocked = $this->futureSlots($id)->where('status', 'open')
            ->update(['status' => 'blocked', 'updated_at' => now(), 'version' => DB::raw('version + 1')]);

        return response()->json([...$this->present($care, $id)[0], 'blockedSlots' => $blocked]);
    }

    /** Takes bookings again: future blocked slots reopen unless a closed period covers them. */
    public function resume(Request $request, ProviderCare $care, string $id): JsonResponse
    {
        $plan = $this->planAt($care, $id, $request);
        abort_unless($plan->plan_status === 'paused', 409, "This cannot be done while it is {$plan->plan_status}.");
        $this->changePlan($care, $plan, ['plan_status' => 'active']);
        $reopened = $this->futureSlots($id)->where('status', 'blocked')
            ->whereNotExists(fn ($closed) => $closed->selectRaw('1')->from('schedule_exceptions')
                ->whereColumn('schedule_exceptions.schedule_id', 'schedule_slots.schedule_id')
                ->where('schedule_exceptions.exception_type', 'closed')
                ->whereColumn('schedule_exceptions.starts_at', '<', 'schedule_slots.ends_at')
                ->whereColumn('schedule_exceptions.ends_at', '>', 'schedule_slots.starts_at'))
            ->update(['status' => 'open', 'updated_at' => now(), 'version' => DB::raw('version + 1')]);

        return response()->json([...$this->present($care, $id)[0], 'reopenedSlots' => $reopened]);
    }

    /** Ends the plan for good. Future unbooked slots are cancelled; booked visits stand. */
    public function end(Request $request, ProviderCare $care, string $id): JsonResponse
    {
        $plan = $this->planAt($care, $id, $request);
        abort_unless(in_array($plan->plan_status, ['active', 'paused'], true), 409, "This cannot be done while it is {$plan->plan_status}.");
        $this->changePlan($care, $plan, ['plan_status' => 'ended']);
        $cancelled = $this->futureSlots($id)->whereIn('status', ['open', 'blocked'])->where('booked_count', 0)
            ->update(['status' => 'cancelled', 'updated_at' => now(), 'version' => DB::raw('version + 1')]);
        $booked = DB::table('appointments')->whereIn('slot_id', $this->futureSlots($id)->select('id'))
            ->whereIn('status', ['requested', 'confirmed', 'checked_in'])->count();

        return response()->json([...$this->present($care, $id)[0], 'cancelledSlots' => $cancelled, 'bookedAppointments' => $booked]);
    }

    /**
     * The plan's coming times over up to two weeks (Dhaka days), with the version each action needs.
     */
    public function slots(Request $request, ProviderCare $care, string $id): JsonResponse
    {
        $this->ownedPlan($care, $id);
        $data = $request->validate([
            'from' => ['sometimes', 'date_format:Y-m-d'],
            'days' => ['sometimes', 'integer', 'min:1', 'max:14'],
        ]);
        $from = CarbonImmutable::parse($data['from'] ?? now('Asia/Dhaka')->toDateString(), 'Asia/Dhaka')->startOfDay();
        $until = $from->addDays((int) ($data['days'] ?? 7));
        $rows = DB::table('schedule_slots')->where('schedule_id', $id)
            ->where('starts_at', '>=', max($from->utc(), CarbonImmutable::now()->utc()))->where('starts_at', '<', $until->utc())
            ->orderBy('starts_at')->limit(500)->get();

        return response()->json(['data' => $rows->map(fn ($slot): array => [
            'id' => $slot->id,
            'startsAt' => CarbonImmutable::parse($slot->starts_at, 'UTC')->toIso8601ZuluString(),
            'endsAt' => CarbonImmutable::parse($slot->ends_at, 'UTC')->toIso8601ZuluString(),
            'capacity' => (int) $slot->capacity,
            'bookedCount' => (int) $slot->booked_count,
            'status' => $slot->status,
            'version' => (int) $slot->version,
        ])->all()]);
    }

    /**
     * Sets the fee for a follow-up or report review from a moment on. The fee in force
     * for that visit type ends there, so the history stays and periods never overlap.
     */
    public function storeFee(Request $request, ProviderCare $care, string $id): JsonResponse
    {
        $plan = $this->planAt($care, $id, $request);
        abort_if($plan->plan_status === 'ended', 409, 'An ended plan cannot change.');
        $data = $request->validate([
            'visitType' => ['required', 'in:follow_up,report_review'],
            'amountMinor' => ['required', 'integer', 'min:0', 'max:100000000'],
            'followUpValidDays' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:365'],
            'effectiveFrom' => ['sometimes', ...Timestamp::RULES],
        ]);
        $from = isset($data['effectiveFrom']) ? CarbonImmutable::parse($data['effectiveFrom'])->utc() : CarbonImmutable::now()->utc();
        abort_if($from->lt(now()->subMinute()), 422, 'A fee cannot start in the past.');

        DB::table('consultation_fees')->where('schedule_id', $id)->where('visit_type', $data['visitType'])
            ->where('effective_from', '>=', $from)->delete();
        DB::table('consultation_fees')->where('schedule_id', $id)->where('visit_type', $data['visitType'])
            ->where(fn ($open) => $open->whereNull('effective_until')->orWhere('effective_until', '>', $from))
            ->update(['effective_until' => $from]);
        $feeId = (string) Str::uuid();
        DB::table('consultation_fees')->insert([
            'id' => $feeId,
            'schedule_id' => $id,
            'visit_type' => $data['visitType'],
            'amount_minor' => $data['amountMinor'],
            'currency' => DB::table('schedules')->where('id', $id)->value('currency') ?? 'BDT',
            'follow_up_valid_days' => $data['visitType'] === 'follow_up' ? ($data['followUpValidDays'] ?? 14) : null,
            'effective_from' => $from,
            'created_by' => $request->user()->getKey(),
            'created_at' => now(),
        ]);
        $this->changePlan($care, $plan, []);

        return response()->json($this->present($care, $id)[0], 201);
    }

    /**
     * Stops a weekly rule from a date (Dhaka). The rule is kept for the record; future
     * unbooked open slots it produced from that date are cancelled.
     */
    public function endRule(Request $request, ProviderCare $care, string $id, string $ruleId): JsonResponse
    {
        $this->ownedPlan($care, $id);
        $data = $request->validate(['from' => ['required', 'date_format:Y-m-d', 'after_or_equal:today']]);
        $rule = DB::table('schedule_rules')->where('id', $ruleId)->where('schedule_id', $id)->lockForUpdate()->first();
        abort_if($rule === null, 404);
        $from = CarbonImmutable::parse($data['from'], 'Asia/Dhaka')->startOfDay();
        abort_if($rule->valid_until !== null && $rule->valid_until < $from->toDateString(), 409, 'This rule has already ended.');
        DB::table('schedule_rules')->where('id', $ruleId)->update([
            'valid_until' => $from->subDay()->toDateString(), 'updated_at' => now(), 'version' => DB::raw('version + 1'),
        ]);

        $cancelled = 0;
        $slots = $this->futureSlots($id)->where('starts_at', '>=', $from->utc())->where('status', 'open')->where('booked_count', 0)
            ->select('id', 'starts_at')->get();
        foreach ($slots as $slot) {
            $local = CarbonImmutable::parse($slot->starts_at, 'UTC')->timezone('Asia/Dhaka');
            $time = $local->format('H:i:s');
            if ($local->dayOfWeek === (int) $rule->weekday && $time >= $rule->starts_at && $time < $rule->ends_at) {
                $cancelled += DB::table('schedule_slots')->where('id', $slot->id)->where('booked_count', 0)
                    ->update(['status' => 'cancelled', 'updated_at' => now(), 'version' => DB::raw('version + 1')]);
            }
        }
        $care->log($ruleId, true);

        return response()->json(['id' => $ruleId, 'cancelledSlots' => $cancelled]);
    }

    /** Materialises the plan's slots over a date range. Safe to call repeatedly. */
    public function generate(Request $request, ProviderCare $care, string $id): JsonResponse
    {
        $this->ownedPlan($care, $id);
        $data = $request->validate([
            'from' => ['required', 'date_format:Y-m-d'],
            'to' => ['required', 'date_format:Y-m-d', 'after_or_equal:from'],
        ]);

        $created = $this->slots->generate(
            $id,
            CarbonImmutable::parse($data['from'], 'Asia/Dhaka')->startOfDay(),
            CarbonImmutable::parse($data['to'], 'Asia/Dhaka')->endOfDay(),
        );

        return response()->json(['created' => $created]);
    }

    /** The owned plan, locked, after checking the version the caller read (409 when stale). */
    private function planAt(ProviderCare $care, string $id, Request $request): object
    {
        $version = (int) $request->validate(['version' => ['required', 'integer', 'min:1']])['version'];
        $plan = $care->owned('schedules')->where('schedules.id', $id)->where('schedules.is_plan', true)
            ->lockForUpdate()->select('id', 'version', 'plan_status')->first();
        abort_if($plan === null, 404);
        abort_if((int) $plan->version !== $version, 409, 'Someone changed this plan. Reload and try again.');

        return $plan;
    }

    /**
     * @param  array<string, mixed>  $changes
     */
    private function changePlan(ProviderCare $care, object $plan, array $changes): void
    {
        DB::table('schedules')->where('id', $plan->id)->update([...$changes, 'updated_at' => now(), 'version' => DB::raw('version + 1')]);
        $care->log($plan->id, true);
    }

    /**
     * The follow-up and report-review fees in force now or set for later, per plan.
     *
     * @param  list<string>  $planIds
     * @return array<string, list<array<string, mixed>>>
     */
    private function currentFees(array $planIds): array
    {
        $rows = DB::table('consultation_fees')->whereIn('schedule_id', $planIds)
            ->where(fn ($open) => $open->whereNull('effective_until')->orWhere('effective_until', '>', now()))
            ->orderBy('visit_type')->orderBy('effective_from')->get();
        $fees = [];
        foreach ($rows as $row) {
            $fees[(string) $row->schedule_id][] = [
                'id' => $row->id,
                'visitType' => $row->visit_type,
                'amountMinor' => (int) $row->amount_minor,
                'currency' => $row->currency,
                'followUpValidDays' => $row->follow_up_valid_days === null ? null : (int) $row->follow_up_valid_days,
                'effectiveFrom' => CarbonImmutable::parse($row->effective_from, 'UTC')->toIso8601ZuluString(),
                'effectiveUntil' => $row->effective_until === null ? null : CarbonImmutable::parse($row->effective_until, 'UTC')->toIso8601ZuluString(),
            ];
        }

        return $fees;
    }

    private function futureSlots(string $id): Builder
    {
        return DB::table('schedule_slots')->where('schedule_id', $id)->where('starts_at', '>', now());
    }

    /** 404s unless the plan belongs to the acting professional in this workspace. */
    private function ownedPlan(ProviderCare $care, string $id): void
    {
        $care->owned('schedules')->where('schedules.id', $id)->where('schedules.is_plan', true)->firstOrFail();
    }

    /**
     * Refuses a chamber or department the provider does not practise in.
     *
     * A facility counts when it belongs to this workspace's organization, or when
     * the professional has an active affiliation with it. A department must belong
     * to this workspace's organization.
     */
    private function assertOwnPlace(ProviderCare $care, ?string $facilityId, ?string $departmentId): void
    {
        $organizationId = DB::table('workspaces')->where('id', $care->workspace)->value('organization_id');

        if ($facilityId !== null) {
            $ownFacility = DB::table('healthcare_facilities')
                ->join('healthcare_organizations', 'healthcare_organizations.id', '=', 'healthcare_facilities.healthcare_organization_id')
                ->where('healthcare_facilities.id', $facilityId)
                ->where(fn ($query) => $query
                    ->when($organizationId !== null, fn ($own) => $own->where('healthcare_organizations.organization_id', $organizationId))
                    ->orWhereExists(fn ($affiliated) => $affiliated->selectRaw('1')->from('professional_affiliations')
                        ->whereColumn('professional_affiliations.facility_id', 'healthcare_facilities.id')
                        ->where('professional_affiliations.professional_id', $care->professional)
                        ->where('professional_affiliations.status', 'active')))
                ->exists();
            abort_unless($ownFacility, 422, 'Choose a facility you practise in.');
        }

        if ($departmentId !== null) {
            abort_unless($organizationId !== null && DB::table('departments')->where('id', $departmentId)
                ->where('organization_id', $organizationId)->exists(), 422, 'Choose a department of this organization.');
        }
    }
}
