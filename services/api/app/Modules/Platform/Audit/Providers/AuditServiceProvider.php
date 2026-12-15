<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Providers;

use App\Modules\Platform\Audit\Contracts\AuditLogger;
use App\Modules\Platform\Audit\Contracts\ClinicalAccessEvent;
use App\Modules\Platform\Audit\Contracts\FinancialEvent;
use App\Modules\Platform\Audit\Listeners\RecordAuthenticationEvent;
use App\Modules\Platform\Audit\Listeners\RecordAuthorizationEvent;
use App\Modules\Platform\Audit\Listeners\RecordClinicalAccessEvent;
use App\Modules\Platform\Audit\Listeners\RecordFinancialEvent;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authentication\Events\SuspiciousLoginDetected;
use App\Modules\Platform\Authorization\Events\BreakGlassAccessGranted;
use App\Modules\Platform\Authorization\Events\PermissionGranted;
use App\Modules\Platform\Authorization\Events\PermissionRevoked;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AuditServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(AuditLogger::class, AuditService::class);
    }

    public function boot(): void
    {
        Event::listen([PermissionGranted::class, PermissionRevoked::class, BreakGlassAccessGranted::class], RecordAuthorizationEvent::class);
        Event::listen(SuspiciousLoginDetected::class, RecordAuthenticationEvent::class);
        Event::listen(ClinicalAccessEvent::class, RecordClinicalAccessEvent::class);
        Event::listen(FinancialEvent::class, RecordFinancialEvent::class);
    }
}
