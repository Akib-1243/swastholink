<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Providers;

use App\Modules\Platform\Audit\Contracts\AuditLogger;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Support\ServiceProvider;

class AuditServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(AuditLogger::class, AuditService::class);
    }
}
