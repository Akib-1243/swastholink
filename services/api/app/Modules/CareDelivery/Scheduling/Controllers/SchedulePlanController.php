<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Scheduling\Controllers;

use App\Modules\CareDelivery\Appointments\Services\ProviderCare;
use App\Modules\CareDelivery\Scheduling\Services\SlotGenerationService;
use App\Shared\Http\Timestamp;
use Carbon\CarbonImmutable;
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
        $plans = $care->owned('schedules')->where('schedules.is_plan', true)
            ->orderBy('schedules.created_at')
            ->select('id', 'version', 'facility_id', 'department_id', 'visit_mode', 'slot_minutes',
                'timezone', 'booking_mode', 'plan_status', 'fee_minor', 'currency')
            ->get();

        $ids = $plans->pluck('id')->all();
        $rules = DB::table('schedule_rules')->whereIn('schedule_id', $ids)->orderBy('weekday')->get()->groupBy('schedule_id');
        $exceptions = DB::table('schedule_exceptions')->whereIn('schedule_id', $ids)->orderBy('starts_at')->get()->groupBy('schedule_id');

        return response()->json(['data' => $plans->map(fn ($plan): array => [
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
        ])->all()]);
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
