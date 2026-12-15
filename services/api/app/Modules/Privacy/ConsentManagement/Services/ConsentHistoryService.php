<?php

declare(strict_types=1);

namespace App\Modules\Privacy\ConsentManagement\Services;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Enums\ConsentStatus;
use App\Modules\Privacy\ConsentManagement\Models\Consent;

/** Call in the same transaction as the change, so the history and the consent always agree. */
final class ConsentHistoryService
{
    public function record(Consent $consent, User $actor, ConsentStatus $event): void
    {
        $consent->events()->create([
            'actor_user_id' => $actor->id,
            'event_type' => $event->value,
            'occurred_at' => now(),
        ]);
    }
}
