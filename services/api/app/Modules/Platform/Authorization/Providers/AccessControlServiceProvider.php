<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Providers;

use App\Modules\Platform\Audit\Events\AuditIntegrityViolationDetected;
use App\Modules\Platform\Authorization\Contracts\AuthorizationServiceContract;
use App\Modules\Platform\Authorization\Events\BreakGlassAccessGranted;
use App\Modules\Platform\Authorization\Events\PermissionGranted;
use App\Modules\Platform\Authorization\Events\PermissionRevoked;
use App\Modules\Platform\Authorization\Events\RoleAssigned;
use App\Modules\Platform\Authorization\Events\RoleRevoked;
use App\Modules\Platform\Authorization\Listeners\InvalidateAuthorizationCache;
use App\Modules\Platform\Authorization\Listeners\NotifySecurityTeam;
use App\Modules\Platform\Authorization\Services\AuthorizationService;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AccessControlServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(AuthorizationServiceContract::class, AuthorizationService::class);
    }

    public function boot(): void
    {
        Event::listen([PermissionGranted::class, PermissionRevoked::class], InvalidateAuthorizationCache::class);
        Event::listen([RoleAssigned::class, RoleRevoked::class, BreakGlassAccessGranted::class, AuditIntegrityViolationDetected::class], NotifySecurityTeam::class);
    }
}
