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
        Schema::create('access_reviews', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->index()->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('membership_id')->constrained('memberships')->restrictOnDelete();
            $table->foreignUuid('reviewer_id')->index()->constrained('users')->restrictOnDelete();
            $table->string('decision', 16);
            $table->text('comment')->nullable();
            $table->timestamp('reviewed_at');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['membership_id', 'reviewed_at']);
        });

        Schema::create('master_data_entries', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('namespace', 64);
            $table->string('code', 64);
            $table->string('display');
            $table->string('display_bn')->nullable();
            $table->string('release', 32);
            $table->string('status', 16)->default('active');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->unique(['namespace', 'code', 'release']);
        });

        Schema::create('administrative_areas', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('level', 16);
            $table->string('code', 16);
            $table->uuid('parent_id')->nullable()->index();
            $table->string('name_en', 120);
            $table->string('name_bn', 120)->nullable();
            $table->string('status', 16)->default('active');
            $table->string('source_version', 32);
            $table->timestamps();
            $table->unique(['level', 'code']);
        });
        Schema::table('administrative_areas', function (Blueprint $table): void {
            $table->foreign('parent_id')->references('id')->on('administrative_areas')->restrictOnDelete();
        });

        Schema::create('workspace_settings', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->string('setting_key', 100);
            $table->jsonb('value');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->unique(['workspace_id', 'setting_key']);
        });

        Schema::create('locations', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->index()->constrained('organizations')->restrictOnDelete();
            $table->foreignUuid('facility_id')->nullable()->index()->constrained('healthcare_facilities')->restrictOnDelete();
            $table->string('name', 150);
            $table->foreignUuid('area_id')->nullable()->index()->constrained('administrative_areas')->restrictOnDelete();
            $table->string('address_line', 300)->nullable();
            $table->decimal('latitude', 9, 6)->nullable();
            $table->decimal('longitude', 9, 6)->nullable();
            $table->string('status', 16)->default('active');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE access_reviews ADD CONSTRAINT access_reviews_decision_check CHECK (decision IN ('keep', 'reduce', 'remove'))");
            DB::statement("ALTER TABLE master_data_entries ADD CONSTRAINT master_data_entries_status_check CHECK (status IN ('active', 'retired'))");
            DB::statement("ALTER TABLE administrative_areas ADD CONSTRAINT administrative_areas_level_check CHECK (level IN ('division', 'district', 'upazila'))");
            DB::statement("ALTER TABLE administrative_areas ADD CONSTRAINT administrative_areas_status_check CHECK (status IN ('active', 'retired'))");
            DB::statement("ALTER TABLE administrative_areas ADD CONSTRAINT administrative_areas_parent_check CHECK ((level = 'division') = (parent_id IS NULL))");
            DB::statement("ALTER TABLE locations ADD CONSTRAINT locations_status_check CHECK (status IN ('active', 'inactive'))");
            DB::statement('ALTER TABLE locations ADD CONSTRAINT locations_coordinates_check CHECK ((latitude IS NULL) = (longitude IS NULL))');
        }
    }

    public function down(): void
    {
        foreach (['locations', 'workspace_settings', 'administrative_areas', 'master_data_entries', 'access_reviews'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
