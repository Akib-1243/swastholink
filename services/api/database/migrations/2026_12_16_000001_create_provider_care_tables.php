<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prescriptions', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('record_id')->unique()->constrained('patient_records')->restrictOnDelete();
            $table->string('medication');
            $table->text('instructions');
            $table->boolean('cancelled')->default(false);
            $table->timestamps();
        });
        Schema::create('schedules', function (Blueprint $table): void {
            $this->scope($table);
            $table->timestamp('starts_at');
            $table->boolean('available')->default(true);
            $table->unique(['professional_id', 'starts_at']);
        });
        Schema::create('appointments', function (Blueprint $table): void {
            $this->scope($table);
            $table->foreignUuid('patient_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('schedule_id')->constrained()->restrictOnDelete();
            $table->string('status', 20)->default('pending');
        });
        Schema::create('diagnostic_orders', function (Blueprint $table): void {
            $this->scope($table);
            $table->foreignUuid('patient_id')->constrained()->restrictOnDelete();
            $table->string('test_name');
            $table->foreignUuid('result_id')->nullable()->unique()->constrained('diagnostic_reports')->restrictOnDelete();
            $table->string('status', 20)->default('ordered');
        });
    }

    private function scope(Blueprint $table): void
    {
        $table->uuid('id')->primary();
        $table->foreignUuid('workspace_id')->constrained()->restrictOnDelete();
        $table->foreignUuid('professional_id')->constrained()->restrictOnDelete();
        $table->unsignedInteger('version')->default(1);
        $table->timestamps();
        $table->index(['workspace_id', 'professional_id']);
    }

    public function down(): void
    {
        foreach (['diagnostic_orders', 'appointments', 'schedules', 'prescriptions'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
