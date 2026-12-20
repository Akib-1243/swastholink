<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * One signature per signed version of a clinical record (Slice 4).
 *
 * A record version is identified by `patient_records.version`; a new signature
 * is written after an amendment moves the record to a new version.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clinical_record_signatures', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('record_id')->constrained('patient_records')->restrictOnDelete();
            $table->foreignUuid('signed_by')->constrained('users')->restrictOnDelete();
            $table->unsignedInteger('record_version');
            $table->char('content_hash', 64);
            $table->timestampTz('signed_at');
            $table->timestampTz('created_at')->nullable();
            $table->unique(['record_id', 'record_version']);
            $table->index(['signed_by', 'signed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clinical_record_signatures');
    }
};
