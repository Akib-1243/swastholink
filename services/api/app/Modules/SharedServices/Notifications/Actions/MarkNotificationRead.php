<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Notifications\Actions;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Notifications\Models\Notification;
use App\Modules\SharedServices\Notifications\Policies\NotificationPolicy;

/** Safe to repeat: the first time it was read is kept. */
final class MarkNotificationRead
{
    public function __construct(private NotificationPolicy $policy) {}

    public function handle(User $actor, Notification $notification): bool
    {
        abort_unless($this->policy->markRead($actor, $notification), 403);
        $changed = Notification::query()->whereKey($notification->id)->whereNull('read_at')->update(['read_at' => now()]);
        $notification->refresh();

        return $changed === 1;
    }
}
