<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Records of processing activities (gap G-06, Slice 26; PDPO s.18–19).
 *
 * One row per activity: what is processed, why, on what legal basis, and how long the record is kept — at least
 * five years. A null workspace is a platform-wide activity.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('processing_records', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->nullable()->constrained('workspaces')->restrictOnDelete();
            $table->string('purpose', 190);
            $table->json('data_categories');
            $table->string('legal_basis', 64);
            $table->unsignedInteger('retention_days');
            $table->boolean('cross_border_transfer')->default(false);
            $table->foreignUuid('recorded_by')->constrained('users')->restrictOnDelete();
            $table->timestampTz('reviewed_at')->nullable();
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['workspace_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE processing_records ADD CONSTRAINT processing_records_legal_basis_check CHECK (legal_basis IN ('consent', 'contract', 'legal_obligation', 'vital_interest', 'public_task', 'legitimate_interest'))");
            DB::statement('ALTER TABLE processing_records ADD CONSTRAINT processing_records_retention_check CHECK (retention_days >= 1825)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('processing_records');
    }
};
