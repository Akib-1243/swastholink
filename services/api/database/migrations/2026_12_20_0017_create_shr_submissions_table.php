<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Outbound SHR connector ledger (gap G-20, Slice 30).
 *
 * One row per request to send a patient's records to the Shared Health Record. The bundle itself is never stored:
 * only its digest, its size and what the endpoint answered.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shr_submissions', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('patient_id')->constrained('patients')->restrictOnDelete();
            $table->foreignUuid('requested_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('status', 16);
            $table->char('bundle_digest', 64)->nullable();
            $table->unsignedInteger('resource_count')->default(0);
            $table->unsignedInteger('attempts')->default(0);
            $table->unsignedSmallInteger('response_code')->nullable();
            $table->string('error_code', 64)->nullable();
            $table->text('error_detail')->nullable();
            $table->timestampTz('submitted_at')->nullable();
            $table->timestampsTz();
            $table->index(['workspace_id', 'created_at']);
            $table->index(['patient_id', 'created_at']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE shr_submissions ADD CONSTRAINT shr_submissions_status_check CHECK (status IN ('pending', 'sent', 'failed'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('shr_submissions');
    }
};
