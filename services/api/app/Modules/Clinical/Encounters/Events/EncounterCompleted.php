<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Encounters\Events;

use App\Modules\Clinical\Encounters\Models\Encounter;

/** Raised when a visit is given its end time. */
final class EncounterCompleted
{
    public function __construct(public readonly Encounter $encounter) {}
}
