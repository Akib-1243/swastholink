<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\SpecimenManagement\Services;

use App\Modules\Diagnostics\SpecimenManagement\Models\Specimen;
use App\Modules\Diagnostics\SpecimenManagement\Models\SpecimenEvent;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Collection;

/**
 * Appends one step to a specimen's event chain (gap G-18). Call inside the transaction of the change it records.
 */
final class SpecimenEventService
{
    public function record(Specimen $specimen, string $eventType, ?string $fromStatus, ?string $toStatus, ?User $actor, ?string $note = null): SpecimenEvent
    {
        $next = (int) SpecimenEvent::query()->where('specimen_id', $specimen->id)->max('sequence') + 1;

        return SpecimenEvent::query()->create([
            'specimen_id' => $specimen->id,
            'actor_id' => $actor?->id,
            'event_type' => $eventType,
            'from_status' => $fromStatus,
            'to_status' => $toStatus,
            'note' => $note,
            'sequence' => $next,
            'occurred_at' => now(),
        ]);
    }

    /**
     * The chain of one specimen, oldest first.
     *
     * @return Collection<int, SpecimenEvent>
     */
    public function forSpecimen(string $specimenId): Collection
    {
        return SpecimenEvent::query()->where('specimen_id', $specimenId)->orderBy('sequence')->get();
    }
}
