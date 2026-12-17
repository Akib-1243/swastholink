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
        Schema::create('telehealth_sessions', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('consultation_id')->index()->constrained('consultations')->restrictOnDelete();
            $table->string('provider_key', 32);
            $table->text('provider_session_ref_encrypted');
            $table->string('status', 16)->default('scheduled');
            $table->timestampTz('starts_at')->nullable();
            $table->timestampTz('ends_at')->nullable();
            $table->boolean('recording_allowed')->default(false);
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE telehealth_sessions ADD CONSTRAINT telehealth_sessions_status_check CHECK (status IN ('scheduled', 'live', 'ended', 'failed'))");
            DB::statement('ALTER TABLE telehealth_sessions ADD CONSTRAINT telehealth_sessions_window_check CHECK (ends_at IS NULL OR starts_at IS NULL OR ends_at >= starts_at)');
            DB::statement('ALTER TABLE telehealth_sessions ADD CONSTRAINT telehealth_sessions_no_recording_check CHECK (recording_allowed = false)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('telehealth_sessions');
    }
};
