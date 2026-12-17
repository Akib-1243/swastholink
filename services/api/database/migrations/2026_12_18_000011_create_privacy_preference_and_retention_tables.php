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
        // What a user chooses about their own data. One row per setting.
        Schema::create('privacy_preferences', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('preference_key', 64);
            $table->boolean('enabled')->default(true);
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->unique(['user_id', 'preference_key']);
        });

        // A request from a person to see, correct or delete their own data.
        Schema::create('data_subject_requests', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('patient_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('request_type', 32);
            $table->string('status', 32)->default('open');
            $table->timestamp('resolved_at')->nullable();
            $table->text('note')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['user_id', 'created_at']);
        });

        // How long a kind of data is kept, and whether a legal hold keeps it longer.
        Schema::create('retention_rules', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('scope', 64);
            $table->unsignedInteger('retention_days');
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->unique('scope');
        });

        Schema::create('legal_holds', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('scope_id')->constrained('retention_rules')->cascadeOnDelete();
            $table->string('reason', 255);
            $table->timestamp('placed_at');
            $table->timestamp('released_at')->nullable();
            $table->timestamps();
            $table->index(['scope_id', 'released_at']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE data_subject_requests ADD CONSTRAINT data_subject_requests_type_check CHECK (request_type IN ('access', 'correction', 'deletion', 'restriction', 'portability'))");
            DB::statement("ALTER TABLE data_subject_requests ADD CONSTRAINT data_subject_requests_status_check CHECK (status IN ('open', 'in_progress', 'resolved', 'rejected'))");
            DB::statement('ALTER TABLE retention_rules ADD CONSTRAINT retention_rules_days_check CHECK (retention_days > 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('legal_holds');
        Schema::dropIfExists('retention_rules');
        Schema::dropIfExists('data_subject_requests');
        Schema::dropIfExists('privacy_preferences');
    }
};
