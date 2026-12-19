<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Scheduling\Services;

use App\Modules\CareDelivery\Appointments\Services\ProviderCare;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

final class ScheduleService
{
    public function listing(ProviderCare $care, bool $futureOnly, bool $availableOnly, ?string $date): Builder
    {
        $slots = $care->owned('schedules')->where('schedules.is_plan', false)->select('schedules.*')->addSelect([
            'booked' => DB::table('appointments')->selectRaw('count(*)')->whereColumn('appointments.schedule_id', 'schedules.id')->where('appointments.status', '!=', 'cancelled'),
        ])->orderBy('schedules.starts_at');

        if ($futureOnly) {
            $slots->where('schedules.starts_at', '>', now())->when($availableOnly, fn ($query) => $query->where('schedules.available', true));
        }

        if ($date !== null) {
            $day = Carbon::parse($date, 'Asia/Dhaka')->startOfDay()->utc();
            $slots->where('schedules.starts_at', '>=', $day)->where('schedules.starts_at', '<', $day->copy()->addDay());
        }

        return $slots;
    }

    public function create(ProviderCare $care, string $startsAt): string
    {
        $start = Carbon::parse($startsAt)->utc();
        abort_unless($start->minute % 30 === 0 && $start->second === 0 && $start->micro === 0, 422);
        abort_if($care->professional === null, 403);
        DB::table('professionals')->where('id', $care->professional)->lockForUpdate()->firstOrFail();
        abort_if(DB::table('schedules')->where('schedules.professional_id', $care->professional)->where('schedules.is_plan', false)
            ->where('schedules.starts_at', $start)->exists(), 409);

        return $care->create('schedules', ['starts_at' => $start]);
    }

    public function setAvailability(ProviderCare $care, string $id, bool $available): void
    {
        $care->owned('schedules')->where('schedules.id', $id)->where('schedules.is_plan', false)->where('schedules.starts_at', '>', now())->lockForUpdate()->firstOrFail();
        abort_if(DB::table('appointments')->where('appointments.schedule_id', $id)->where('appointments.status', '!=', 'cancelled')->exists(), 409);
        $care->change('schedules', $id, ['available' => $available]);
    }

    public function reserve(ProviderCare $care, string $id, string $patient): void
    {
        Patient::query()->whereKey($patient)->lockForUpdate()->firstOrFail();
        $slot = $care->owned('schedules')->where('schedules.id', $id)->where('schedules.is_plan', false)->lockForUpdate()->firstOrFail();
        abort_if(! $slot->available || Carbon::parse($slot->starts_at)->isPast(), 409);
        // Both tables carry starts_at and status, so every reference is qualified.
        abort_if(DB::table('appointments')->join('schedules', 'appointments.schedule_id', '=', 'schedules.id')
            ->where('appointments.patient_id', $patient)->where('schedules.starts_at', $slot->starts_at)
            ->where('appointments.status', '!=', 'cancelled')->exists(), 409);

        $this->writeAvailability($care, $id, false);
    }

    public function release(ProviderCare $care, string $id): void
    {
        $this->writeAvailability($care, $id, true);
    }

    private function writeAvailability(ProviderCare $care, string $id, bool $available): void
    {
        // A weekly plan's placeholder time is never offered, so it is never freed either.
        $care->owned('schedules')->where('schedules.id', $id)->where('schedules.is_plan', false)
            ->update(['available' => $available, 'updated_at' => now(), 'version' => DB::raw('schedules.version + 1')]);
    }
}
