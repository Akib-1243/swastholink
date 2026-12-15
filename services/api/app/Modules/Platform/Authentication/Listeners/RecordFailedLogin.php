<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Listeners;

use App\Modules\Platform\Authentication\Events\SuspiciousLoginDetected;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Auth\Events\Failed;
use Illuminate\Support\Facades\RateLimiter;

/** Counts wrong passwords per account and raises one alert when they pile up. */
final class RecordFailedLogin
{
    private const int ALERT_AFTER = 5;

    private const int WINDOW_SECONDS = 900;

    public static function key(User $user): string
    {
        return 'login-failures:'.$user->id;
    }

    public function handle(Failed $event): void
    {
        if ($event->user instanceof User && RateLimiter::hit(self::key($event->user), self::WINDOW_SECONDS) === self::ALERT_AFTER) {
            SuspiciousLoginDetected::dispatch($event->user, null, null, 'repeated_failures');
        }
    }
}
