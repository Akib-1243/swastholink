<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_requests', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('requester_id')->index()->constrained('users')->restrictOnDelete();
            $table->foreignUuid('patient_id')->index()->constrained('patients')->restrictOnDelete();
            $table->foreignUuid('document_id')->index()->constrained('documents')->restrictOnDelete();
            $table->unsignedInteger('document_version');
            $table->string('task_type', 64);
            $table->string('mode', 16);
            $table->string('status', 16);
            $table->string('model_key', 100);
            $table->uuid('correlation_id');
            $table->timestampTz('finished_at');
            $table->timestamps();
        });
        Schema::create('ai_outputs', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('ai_request_id')->unique()->constrained('ai_requests')->restrictOnDelete();
            $table->text('output_text_encrypted');
            $table->string('review_status', 16)->default('waiting');
            $table->unsignedInteger('version')->default(1);
            $table->timestampTz('generated_at');
            $table->timestampTz('expires_at')->index();
        });
        Schema::create('ai_reviews', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('output_id')->unique()->constrained('ai_outputs')->restrictOnDelete();
            $table->foreignUuid('reviewer_id')->index()->constrained('users')->restrictOnDelete();
            $table->string('decision', 16);
            $table->text('corrected_text_encrypted')->nullable();
            $table->timestampTz('reviewed_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_reviews');
        Schema::dropIfExists('ai_outputs');
        Schema::dropIfExists('ai_requests');
    }
};
