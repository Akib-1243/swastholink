<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;

final class VerifyProductRegistryCommand extends Command
{
    protected $signature = 'swastholink:verify-product-registry';

    protected $description = 'Verify that all domains referenced in config/products.php exist under app/Modules.';

    public function handle(): int
    {
        /** @var array<string, list<string>> $products */
        $products = config('products.products', []);
        $missing = [];

        foreach ($products as $product => $domains) {
            foreach ($domains as $domain) {
                if (! is_dir(app_path("Modules/{$domain}"))) {
                    $missing[] = "{$product}:{$domain}";
                }
            }
        }

        if ($missing !== []) {
            foreach ($missing as $entry) {
                $this->error("Missing product domain directory: {$entry}");
            }

            return self::FAILURE;
        }

        $this->info('Product registry verified ('.count($products).' products).');

        return self::SUCCESS;
    }
}
