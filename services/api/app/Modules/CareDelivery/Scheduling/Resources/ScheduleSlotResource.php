<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Scheduling\Resources;

use App\Modules\CareDelivery\Scheduling\Models\ScheduleSlot;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A bookable time as a patient sees it.
 *
 * Only the fields a patient needs to choose are exposed: the plan's fee and
 * visit mode are shown, but no other patient is named, and the raw counters stay
 * behind `available` so the remaining places are readable at a glance.
 *
 * @mixin ScheduleSlot
 */
final class ScheduleSlotResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ScheduleSlot $slot */
        $slot = $this->resource;

        return [
            'id' => $slot->id,
            'professionalId' => $slot->professional_id,
            'startsAt' => $slot->starts_at->utc()->toIso8601ZuluString(),
            'endsAt' => $slot->ends_at->utc()->toIso8601ZuluString(),
            'available' => $slot->hasRoom() ? max($slot->capacity - $slot->booked_count, 0) : 0,
            'visitMode' => $this->when(isset($slot->visit_mode), fn () => $slot->visit_mode),
            'feeMinor' => $this->when(isset($slot->fee_minor), fn () => $slot->fee_minor),
            'currency' => $this->when(isset($slot->currency), fn () => $slot->currency),
            'facilityId' => $this->when(isset($slot->facility_id), fn () => $slot->facility_id),
        ];
    }
}
