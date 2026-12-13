<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

final class FeatureServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        foreach (config('features', []) as $provider) {
            $this->app->register($provider);
        }
    }
}
