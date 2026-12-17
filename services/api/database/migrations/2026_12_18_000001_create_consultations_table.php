<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultations', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('professional_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('patient_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('appointment_id')->nullable()->constrained('appointments')->restrictOnDelete();
            $table->string('modality', 32);
            $table->string('status', 20)->default('scheduled');
            $table->timestamp('starts_at');
            $table->timestamp('ended_at')->nullable();
            $table->text('summary')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['patient_id', 'starts_at']);
            $table->index(['workspace_id', 'professional_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};
