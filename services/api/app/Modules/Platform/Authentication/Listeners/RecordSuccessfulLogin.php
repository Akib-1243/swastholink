<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Listeners;

use App\Modules\Platform\Authentication\Actions\RegisterDevice;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\RateLimiter;

/** Remembers the device and clears the count of failed attempts. */
final class RecordSuccessfulLogin
{
    public function __construct(private RegisterDevice $register) {}

    public function handle(Login $event): void
    {
        if ($event->user instanceof User) {
            RateLimiter::clear(RecordFailedLogin::key($event->user));
            $this->register->handle($event->user, (string) request()->userAgent());
        }
    }
}
