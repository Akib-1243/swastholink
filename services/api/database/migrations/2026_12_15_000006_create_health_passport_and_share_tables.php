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
        // A passport names records. It never copies medical content, so a correction is always shown.
        Schema::create('health_passports', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->unique()->constrained('patients')->restrictOnDelete();
            $table->json('sections');
            $table->timestamp('generated_at');
            $table->timestamps();
        });
        Schema::create('health_passport_records', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('passport_id')->constrained('health_passports')->cascadeOnDelete();
            $table->foreignUuid('record_id')->index()->constrained('patient_records')->restrictOnDelete();
            $table->unsignedInteger('record_version');
            $table->unique(['passport_id', 'record_id']);
        });

        Schema::create('share_links', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('consent_id')->index()->constrained('consent_grants')->restrictOnDelete();
            $table->foreignUuid('created_by')->constrained('users')->restrictOnDelete();
            $table->char('token_hash', 64)->unique();
            $table->timestamp('expires_at');
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();
        });
        Schema::create('share_link_records', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('share_link_id')->constrained('share_links')->restrictOnDelete();
            $table->foreignUuid('record_id')->index()->constrained('patient_records')->restrictOnDelete();
            $table->unique(['share_link_id', 'record_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE share_links ADD CONSTRAINT share_links_dates_check CHECK (expires_at > created_at)');
        }
    }

    public function down(): void
    {
        foreach (['share_link_records', 'share_links', 'health_passport_records', 'health_passports'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
