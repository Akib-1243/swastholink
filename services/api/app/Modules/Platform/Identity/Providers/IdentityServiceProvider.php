<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Providers;

use App\Modules\Platform\Identity\Contracts\IdentityReader;
use App\Modules\Platform\Identity\Services\IdentityService;
use Illuminate\Support\ServiceProvider;

class IdentityServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(IdentityReader::class, IdentityService::class);
    }
}
