<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Providers;

use App\Modules\Platform\Authentication\Events\DeviceRegistered;
use App\Modules\Platform\Authentication\Events\SuspiciousLoginDetected;
use App\Modules\Platform\Authentication\Listeners\NotifySuspiciousLogin;
use App\Modules\Platform\Authentication\Listeners\RecordFailedLogin;
use App\Modules\Platform\Authentication\Listeners\RecordSuccessfulLogin;
use App\Modules\Platform\Identity\Contracts\IdentityReader;
use App\Modules\Platform\Identity\Events\IdentityReconciled;
use App\Modules\Platform\Identity\Notifications\SecurityAlertNotification;
use App\Modules\Platform\Identity\Services\IdentityService;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

/** Identity and sign-in; Authentication has no provider of its own. */
class IdentityServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(IdentityReader::class, IdentityService::class);
    }

    public function boot(): void
    {
        Event::listen(Login::class, RecordSuccessfulLogin::class);
        Event::listen(Failed::class, RecordFailedLogin::class);
        Event::listen([DeviceRegistered::class, SuspiciousLoginDetected::class], NotifySuspiciousLogin::class);
        Event::listen(static function (IdentityReconciled $event): void {
            (new SecurityAlertNotification('Your duplicate SwasthoLink account was closed',
                'An administrator closed this account because you have another one. Sign in with your other account.'))->deliverTo($event->closed);
        });
    }
}
