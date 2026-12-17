<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Notifications\Policies;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Notifications\Models\Notification;

/** Only the person it was sent to can mark it as read. */
final class NotificationPolicy
{
    public function markRead(User $actor, Notification $notification): bool
    {
        return $notification->user_id === $actor->id;
    }
}
