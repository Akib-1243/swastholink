<?php

declare(strict_types=1);

namespace App\Shared\Support;

final class FeatureRegistry
{
    public static function names(array $providers): array
    {
        $names = [];
        foreach ($providers as $provider) {
            if (! is_string($provider) || ! str_starts_with($provider, 'App\\Modules\\') || ! str_ends_with($provider, 'ServiceProvider') || in_array($provider, $names, true)) {
                throw new \InvalidArgumentException('Invalid module provider registry');
            }
            $names[] = $provider;
        }

        return $names;
    }
}
