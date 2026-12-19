<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Scheduling\Services;

use App\Modules\CareDelivery\Scheduling\Enums\ScheduleExceptionType;
use App\Modules\CareDelivery\Scheduling\Enums\SlotStatus;
use App\Modules\CareDelivery\Scheduling\Models\ScheduleRule;
use App\Modules\CareDelivery\Scheduling\Models\ScheduleSlot;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Turns a plan's weekly rules into the bookable slots patients see.
 *
 * The plan's own timezone decides what a weekday and a wall-clock time mean, so
 * a rule of "Sunday 17:00" in Asia/Dhaka produces the same instant regardless of
 * the server's timezone. Slots are stored in UTC like everything else.
 *
 * Generation is idempotent. A slot that already exists is left alone rather than
 * overwritten, so a professional regenerating a week never loses a booking that
 * was taken against an earlier run.
 */
final class SlotGenerationService
{
    /** How far ahead a plan may be materialised in one call. */
    public const MAX_DAYS = 90;

    /**
     * Creates the missing slots for one plan between two dates, inclusive.
     *
     * @return int how many slots were created
     */
    public function generate(string $scheduleId, CarbonImmutable $from, CarbonImmutable $to): int
    {
        $plan = DB::table('schedules')->where('id', $scheduleId)->firstOrFail();
        abort_if($plan->plan_status !== 'active', 409, 'This plan is not active, so it produces no slots.');
        abort_if($from->diffInDays($to) > self::MAX_DAYS, 422, 'Generate at most '.self::MAX_DAYS.' days at a time.');

        $timezone = $plan->timezone ?: 'Asia/Dhaka';
        $minutes = (int) $plan->slot_minutes;
        $rules = ScheduleRule::query()->where('schedule_id', $scheduleId)->get();
        $exceptions = DB::table('schedule_exceptions')->where('schedule_id', $scheduleId)
            ->where('ends_at', '>', $from->startOfDay())->where('starts_at', '<', $to->endOfDay())->get();

        $windows = $this->windows($rules, $exceptions, $timezone, $from, $to);
        $existing = DB::table('schedule_slots')->where('schedule_id', $scheduleId)
            ->whereBetween('starts_at', [$from->startOfDay(), $to->endOfDay()])->pluck('starts_at')
            ->map(fn ($value) => CarbonImmutable::parse($value)->utc()->toDateTimeString())->all();

        $created = 0;

        foreach ($windows as $window) {
            foreach ($this->slice($window['start'], $window['end'], $minutes, $window['capacity']) as $slot) {
                if (in_array($slot['starts_at']->toDateTimeString(), $existing, true)) {
                    continue;
                }

                // Racing generators must not both insert; the unique index on
                // (schedule_id, starts_at) is the real guard, so a collision is
                // skipped rather than treated as a failure.
                $inserted = ScheduleSlot::query()->insertOrIgnore([[
                    'id' => (string) Str::uuid(),
                    'schedule_id' => $scheduleId,
                    'workspace_id' => $plan->workspace_id,
                    'professional_id' => $plan->professional_id,
                    'starts_at' => $slot['starts_at'],
                    'ends_at' => $slot['ends_at'],
                    'capacity' => $slot['capacity'],
                    'booked_count' => 0,
                    'status' => SlotStatus::Open->value,
                    'version' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]]);

                $created += $inserted;
            }
        }

        return $created;
    }

    /**
     * Every window that should produce slots, in the plan's timezone.
     *
     * Rules are applied first, then `closed` exceptions remove any window they
     * touch, then `extra_time` exceptions are added.
     *
     * @param  Collection<int, ScheduleRule>  $rules
     * @param  Collection<int, object>  $exceptions
     * @return list<array{start: CarbonImmutable, end: CarbonImmutable, capacity: int}>
     */
    private function windows($rules, $exceptions, string $timezone, CarbonImmutable $from, CarbonImmutable $to): array
    {
        $closed = $exceptions->where('exception_type', ScheduleExceptionType::Closed->value)
            ->map(fn ($row) => ['start' => CarbonImmutable::parse($row->starts_at)->utc(), 'end' => CarbonImmutable::parse($row->ends_at)->utc()]);
        $windows = [];

        foreach ($rules as $rule) {
            $validFrom = CarbonImmutable::parse($rule->valid_from, $timezone)->startOfDay();
            $validUntil = $rule->valid_until === null ? null : CarbonImmutable::parse($rule->valid_until, $timezone)->startOfDay();

            for ($day = $from->setTimezone($timezone)->startOfDay(); $day->lessThanOrEqualTo($to->setTimezone($timezone)->startOfDay()); $day = $day->addDay()) {
                if ($day->dayOfWeek !== (int) $rule->weekday || $day->lessThan($validFrom)) {
                    continue;
                }

                if ($validUntil !== null && $day->greaterThan($validUntil)) {
                    continue;
                }

                $start = $day->setTimeFromTimeString($rule->starts_at);
                $end = $day->setTimeFromTimeString($rule->ends_at);

                foreach ($this->subtract($start, $end, $closed) as $piece) {
                    $windows[] = ['start' => $piece['start'], 'end' => $piece['end'], 'capacity' => (int) $rule->capacity];
                }
            }
        }

        foreach ($exceptions->where('exception_type', ScheduleExceptionType::ExtraTime->value) as $row) {
            $windows[] = [
                'start' => CarbonImmutable::parse($row->starts_at)->utc(),
                'end' => CarbonImmutable::parse($row->ends_at)->utc(),
                'capacity' => 1,
            ];
        }

        return array_values(array_filter($windows, fn (array $w) => $w['end']->greaterThan($w['start'])));
    }

    /**
     * Cuts the closed periods out of one window.
     *
     * @param  Collection<int, array{start: CarbonImmutable, end: CarbonImmutable}>  $closed
     * @return list<array{start: CarbonImmutable, end: CarbonImmutable}>
     */
    private function subtract(CarbonImmutable $start, CarbonImmutable $end, $closed): array
    {
        $pieces = [['start' => $start->utc(), 'end' => $end->utc()]];

        foreach ($closed as $period) {
            $next = [];

            foreach ($pieces as $piece) {
                if ($period['end']->lessThanOrEqualTo($piece['start']) || $period['start']->greaterThanOrEqualTo($piece['end'])) {
                    $next[] = $piece;

                    continue;
                }

                if ($period['start']->greaterThan($piece['start'])) {
                    $next[] = ['start' => $piece['start'], 'end' => $period['start']];
                }

                if ($period['end']->lessThan($piece['end'])) {
                    $next[] = ['start' => $period['end'], 'end' => $piece['end']];
                }
            }

            $pieces = $next;
        }

        return $pieces;
    }

    /**
     * Splits a window into equal slots, dropping any tail too short to hold one.
     *
     * @return list<array{starts_at: CarbonImmutable, ends_at: CarbonImmutable, capacity: int}>
     */
    private function slice(CarbonImmutable $start, CarbonImmutable $end, int $minutes, int $capacity): array
    {
        $slots = [];

        for ($at = $start; $at->addMinutes($minutes)->lessThanOrEqualTo($end); $at = $at->addMinutes($minutes)) {
            $slots[] = ['starts_at' => $at, 'ends_at' => $at->addMinutes($minutes), 'capacity' => $capacity];
        }

        return $slots;
    }
}
