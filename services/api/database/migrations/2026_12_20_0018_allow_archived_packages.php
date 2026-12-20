<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * A package that was ever public is archived, never deleted. `first_published_at`
 * tells a draft that was never public (which may be deleted) from one that was.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('healthcare_packages', function (Blueprint $table): void {
            $table->timestampTz('first_published_at')->nullable();
        });
        DB::table('healthcare_packages')->where('publication_status', 'published')->update(['first_published_at' => now()]);

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE healthcare_packages DROP CONSTRAINT IF EXISTS healthcare_packages_status_check');
            DB::statement("ALTER TABLE healthcare_packages ADD CONSTRAINT healthcare_packages_status_check CHECK (publication_status IN ('draft', 'published', 'archived'))");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE healthcare_packages DROP CONSTRAINT IF EXISTS healthcare_packages_status_check');
            DB::statement("ALTER TABLE healthcare_packages ADD CONSTRAINT healthcare_packages_status_check CHECK (publication_status IN ('draft', 'published'))");
        }
        Schema::table('healthcare_packages', function (Blueprint $table): void {
            $table->dropColumn('first_published_at');
        });
    }
};
