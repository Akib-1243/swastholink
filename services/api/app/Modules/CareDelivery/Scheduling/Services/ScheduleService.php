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
        $slots = $care->owned('schedules')->select('schedules.*')->addSelect([
            'booked' => DB::table('appointments')->selectRaw('count(*)')->whereColumn('schedule_id', 'schedules.id')->where('status', '!=', 'cancelled'),
        ])->orderBy('starts_at');

        if ($futureOnly) {
            $slots->where('starts_at', '>', now())->when($availableOnly, fn ($query) => $query->where('available', true));
        }

        if ($date !== null) {
            $day = Carbon::parse($date, 'Asia/Dhaka')->startOfDay()->utc();
            $slots->where('starts_at', '>=', $day)->where('starts_at', '<', $day->copy()->addDay());
        }

        return $slots;
    }

    public function create(ProviderCare $care, string $startsAt): string
    {
        $start = Carbon::parse($startsAt)->utc();
        abort_unless($start->minute % 30 === 0 && $start->second === 0 && $start->micro === 0, 422);
        abort_if($care->professional === null, 403);
        DB::table('professionals')->where('id', $care->professional)->lockForUpdate()->firstOrFail();
        abort_if(DB::table('schedules')->where('professional_id', $care->professional)->where('starts_at', $start)->exists(), 409);

        return $care->create('schedules', ['starts_at' => $start]);
    }

    public function setAvailability(ProviderCare $care, string $id, bool $available): void
    {
        $care->owned('schedules')->where('id', $id)->where('starts_at', '>', now())->lockForUpdate()->firstOrFail();
        abort_if(DB::table('appointments')->where('schedule_id', $id)->where('status', '!=', 'cancelled')->exists(), 409);
        $care->change('schedules', $id, ['available' => $available]);
    }

    public function reserve(ProviderCare $care, string $id, string $patient): void
    {
        Patient::query()->whereKey($patient)->lockForUpdate()->firstOrFail();
        $slot = $care->owned('schedules')->where('id', $id)->lockForUpdate()->firstOrFail();
        abort_if(! $slot->available || Carbon::parse($slot->starts_at)->isPast(), 409);
        abort_if(DB::table('appointments')->join('schedules', 'appointments.schedule_id', '=', 'schedules.id')
            ->where('patient_id', $patient)->where('starts_at', $slot->starts_at)->where('status', '!=', 'cancelled')->exists(), 409);

        $this->writeAvailability($care, $id, false);
    }

    public function release(ProviderCare $care, string $id): void
    {
        $this->writeAvailability($care, $id, true);
    }

    private function writeAvailability(ProviderCare $care, string $id, bool $available): void
    {
        $care->owned('schedules')->where('id', $id)
            ->update(['available' => $available, 'updated_at' => now(), 'version' => DB::raw('version + 1')]);
    }
}
