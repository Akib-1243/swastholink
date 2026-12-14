<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Providers;

use App\Modules\Platform\Authorization\Contracts\AuthorizationServiceContract;
use App\Modules\Platform\Authorization\Services\AuthorizationService;
use Illuminate\Support\ServiceProvider;

class AccessControlServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(AuthorizationServiceContract::class, AuthorizationService::class);
    }
}
