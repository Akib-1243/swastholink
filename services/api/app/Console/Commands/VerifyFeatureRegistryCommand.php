<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;

final class VerifyFeatureRegistryCommand extends Command
{
    protected $signature = 'swastholink:verify-feature-registry';

    protected $description = 'Verify that all registered feature ServiceProviders exist and are loadable.';

    public function handle(): int
    {
        /** @var list<class-string> $providers */
        $providers = config('features', []);
        $missing = [];

        foreach ($providers as $provider) {
            if (! class_exists($provider)) {
                $missing[] = $provider;
            }
        }

        if ($missing !== []) {
            foreach ($missing as $provider) {
                $this->error("Missing feature provider: {$provider}");
            }

            return self::FAILURE;
        }

        $this->info('Feature registry verified ('.count($providers).' providers).');

        return self::SUCCESS;
    }
}
