<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('health_monitoring_plans', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained()->restrictOnDelete();
            $table->string('name');
            $table->string('metric_type', 32);
            $table->string('unit', 32)->nullable();
            $table->decimal('target_value', 12, 3)->nullable();
            $table->string('target_direction', 16)->default('within');
            $table->unsignedInteger('frequency_days')->default(1);
            $table->timestamp('started_at');
            $table->timestamp('ended_at')->nullable();
            $table->text('notes')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['patient_id', 'ended_at']);
        });

        Schema::create('health_measurements', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('health_monitoring_plan_id')->nullable()->constrained('health_monitoring_plans')->restrictOnDelete();
            $table->string('metric_type', 32);
            $table->string('unit', 32)->nullable();
            $table->decimal('value', 12, 3);
            $table->timestamp('measured_at');
            $table->string('source', 32)->default('manual');
            $table->text('notes')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['patient_id', 'measured_at']);
            $table->index(['health_monitoring_plan_id', 'measured_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('health_measurements');
        Schema::dropIfExists('health_monitoring_plans');
    }
};
