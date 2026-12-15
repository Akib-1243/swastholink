<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/** Shared lists the product needs before anyone can use it. Safe to run again. */
class ReferenceDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([SpecialtySeeder::class, HealthcareCatalogSeeder::class]);
    }
}
