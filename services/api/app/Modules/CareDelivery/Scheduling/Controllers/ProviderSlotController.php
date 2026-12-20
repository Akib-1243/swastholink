<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Scheduling\Controllers;

use App\Modules\CareDelivery\Appointments\Services\ProviderCare;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * One future slot of the provider's own plan: block it, open it again, or cancel it.
 * Booked visits are never touched here; a slot with an active booking cannot be cancelled.
 */
final class ProviderSlotController
{
    /** open → blocked: no new bookings on this time. */
    public function block(Request $request, ProviderCare $care, string $id): JsonResponse
    {
        return $this->move($request, $care, $id, ['open'], 'blocked');
    }

    /** blocked → open, unless the plan is not active or a closed period covers the time. */
    public function open(Request $request, ProviderCare $care, string $id): JsonResponse
    {
        $slot = $this->slot($request, $care, $id);
        abort_unless(DB::table('schedules')->where('id', $slot->schedule_id)->value('plan_status') === 'active', 409, 'The plan is not taking bookings.');
        $closed = DB::table('schedule_exceptions')->where('schedule_id', $slot->schedule_id)->where('exception_type', 'closed')
            ->where('starts_at', '<', $slot->ends_at)->where('ends_at', '>', $slot->starts_at)->exists();
        abort_if($closed, 409, 'A closed period covers this time.');

        return $this->move($request, $care, $id, ['blocked'], 'open');
    }

    /** open or blocked → cancelled, for good, when nobody holds a booking on it. */
    public function cancel(Request $request, ProviderCare $care, string $id): JsonResponse
    {
        $slot = $this->slot($request, $care, $id);
        $active = DB::table('appointments')->where('slot_id', $id)->whereIn('status', ['requested', 'confirmed', 'checked_in'])->exists();
        abort_if($active, 409, 'Cancel or move the booking on this time first.');

        return $this->move($request, $care, $id, ['open', 'blocked'], 'cancelled', $slot);
    }

    /**
     * @param  list<string>  $from
     */
    private function move(Request $request, ProviderCare $care, string $id, array $from, string $to, ?object $slot = null): JsonResponse
    {
        $slot ??= $this->slot($request, $care, $id);
        abort_unless(in_array($slot->status, $from, true), 409, "This cannot be done while it is {$slot->status}.");
        DB::table('schedule_slots')->where('id', $id)->update(['status' => $to, 'updated_at' => now(), 'version' => DB::raw('version + 1')]);
        $care->log($id, true);
        $fresh = DB::table('schedule_slots')->where('id', $id)->first();

        return response()->json([
            'id' => $fresh->id,
            'scheduleId' => $fresh->schedule_id,
            'startsAt' => str_replace(' ', 'T', (string) $fresh->starts_at),
            'endsAt' => str_replace(' ', 'T', (string) $fresh->ends_at),
            'capacity' => (int) $fresh->capacity,
            'bookedCount' => (int) $fresh->booked_count,
            'status' => $fresh->status,
            'version' => (int) $fresh->version,
        ]);
    }

    /** The provider's own future slot, locked, at the version the caller read. */
    private function slot(Request $request, ProviderCare $care, string $id): object
    {
        $version = (int) $request->validate(['version' => ['required', 'integer', 'min:1']])['version'];
        $slot = $care->owned('schedule_slots')->where('schedule_slots.id', $id)->lockForUpdate()->first();
        abort_if($slot === null, 404);
        abort_if((int) $slot->version !== $version, 409, 'Someone changed this time. Reload and try again.');
        abort_unless(now()->lt($slot->starts_at), 409, 'This time has already started.');

        return $slot;
    }
}
