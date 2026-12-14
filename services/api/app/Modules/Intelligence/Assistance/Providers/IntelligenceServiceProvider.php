<?php

namespace App\Modules\Intelligence\Assistance\Providers;

use App\Integrations\AI\AiClient;
use App\Modules\Intelligence\Assistance\Contracts\IntelligenceGateway;
use Illuminate\Support\ServiceProvider;

class IntelligenceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(IntelligenceGateway::class, AiClient::class);
    }
}
