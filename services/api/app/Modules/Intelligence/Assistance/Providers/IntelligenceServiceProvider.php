<?php
namespace App\Modules\Intelligence\Assistance\Providers;
class IntelligenceServiceProvider extends \Illuminate\Support\ServiceProvider {
    public function register(): void { $this->app->bind(\App\Modules\Intelligence\Assistance\Contracts\IntelligenceGateway::class, \App\Integrations\AI\AiClient::class); }
}
