<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_catalog', function (Blueprint $table): void {
            $this->catalogColumns($table);
            $table->text('description')->nullable();
        });
        Schema::create('test_catalog', function (Blueprint $table): void {
            $this->catalogColumns($table);
            $table->string('specimen_type', 100)->nullable();
        });

        Schema::create('healthcare_packages', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->string('name', 150);
            // Unique everywhere, because the public address has no workspace in it.
            $table->string('slug', 190)->unique();
            $table->string('publication_status', 32)->default('draft');
            $table->unsignedBigInteger('price_minor')->nullable();
            $table->char('currency', 3)->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['workspace_id', 'publication_status']);
        });

        Schema::create('package_items', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('package_id')->constrained('healthcare_packages')->cascadeOnDelete();
            $table->foreignUuid('service_id')->nullable()->constrained('service_catalog')->restrictOnDelete();
            $table->foreignUuid('test_id')->nullable()->constrained('test_catalog')->restrictOnDelete();
            $table->unsignedSmallInteger('quantity')->default(1);
            $table->timestamps();
            $table->unique(['package_id', 'service_id']);
            $table->unique(['package_id', 'test_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            foreach (['service_catalog', 'test_catalog'] as $table) {
                DB::statement("ALTER TABLE {$table} ADD CONSTRAINT {$table}_status_check CHECK (status IN ('active', 'inactive'))");
            }
            DB::statement("ALTER TABLE healthcare_packages ADD CONSTRAINT healthcare_packages_status_check CHECK (publication_status IN ('draft', 'published'))");
            DB::statement('ALTER TABLE healthcare_packages ADD CONSTRAINT healthcare_packages_price_check CHECK (price_minor >= 0 AND (price_minor IS NULL) = (currency IS NULL))');
            DB::statement('ALTER TABLE package_items ADD CONSTRAINT package_items_one_kind_check CHECK ((service_id IS NULL) <> (test_id IS NULL) AND quantity > 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('package_items');
        Schema::dropIfExists('healthcare_packages');
        Schema::dropIfExists('test_catalog');
        Schema::dropIfExists('service_catalog');
    }

    private function catalogColumns(Blueprint $table): void
    {
        $table->uuid('id')->primary();
        $table->string('code', 32)->unique();
        $table->string('name', 150);
        $table->string('slug', 150)->unique();
        $table->string('status', 32)->default('active');
        $table->unsignedInteger('version')->default(1);
        $table->timestamps();
    }
};
