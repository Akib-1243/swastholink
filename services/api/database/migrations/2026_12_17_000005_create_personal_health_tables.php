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
        Schema::create('health_monitoring_plans', function (Blueprint $table): void {
            $this->base($table, 'active');
            $table->string('metric_code', 64);
            $table->string('frequency_text', 120);
            $table->decimal('target_low', 18, 6)->nullable();
            $table->decimal('target_high', 18, 6)->nullable();
            $table->string('unit_code', 32);
            $table->date('starts_on');
            $table->date('ends_on')->nullable();
            $table->foreignUuid('ordered_by')->nullable()->index()->constrained('professionals')->restrictOnDelete();
            $table->index('patient_id');
        });
        Schema::create('health_measurements', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('plan_id')->constrained('health_monitoring_plans')->restrictOnDelete();
            $table->string('metric_code', 64);
            $table->decimal('value_numeric', 18, 6);
            $table->decimal('value_second', 18, 6)->nullable();
            $table->string('unit_code', 32);
            $table->timestamp('measured_at');
            $table->foreignUuid('recorded_by')->index()->constrained('users')->restrictOnDelete();
            $table->string('source', 16)->default('manual');
            $table->string('device_label', 120)->nullable();
            $table->timestamps();
            $table->index(['patient_id', 'metric_code', 'measured_at']);
            $table->index(['plan_id', 'measured_at']);
        });
        Schema::create('preventive_health_plans', function (Blueprint $table): void {
            $this->base($table, 'due');
            $table->string('intervention_code', 64);
            $table->string('title', 200);
            $table->date('due_on')->nullable();
            $table->foreignUuid('completed_record_id')->nullable()->index()->constrained('patient_records')->restrictOnDelete();
            $table->index(['patient_id', 'due_on']);
        });
        Schema::create('maternal_health_episodes', function (Blueprint $table): void {
            $this->base($table, 'active');
            $table->foreignUuid('lead_professional_id')->nullable()->index()->constrained('professionals')->restrictOnDelete();
            $table->date('started_on');
            $table->date('last_menstrual_on')->nullable();
            $table->date('estimated_due_on')->nullable();
            $table->date('ended_on')->nullable();
            $table->string('outcome_code', 64)->nullable();
            $table->index('patient_id');
        });

        DB::statement("CREATE UNIQUE INDEX health_monitoring_plans_active_unique ON health_monitoring_plans (patient_id, workspace_id, metric_code) WHERE status = 'active'");
        DB::statement("CREATE UNIQUE INDEX maternal_health_episodes_active_unique ON maternal_health_episodes (patient_id) WHERE status = 'active'");

        if (DB::getDriverName() === 'pgsql') {
            foreach ([
                'health_monitoring_plans_status_check' => ['health_monitoring_plans', "status IN ('active', 'paused', 'ended')"],
                'health_monitoring_plans_target_check' => ['health_monitoring_plans', 'target_high >= target_low'],
                'health_monitoring_plans_dates_check' => ['health_monitoring_plans', 'ends_on >= starts_on'],
                'health_measurements_source_check' => ['health_measurements', "source IN ('manual', 'device')"],
                'preventive_health_plans_status_check' => ['preventive_health_plans', "status IN ('due', 'completed', 'declined', 'cancelled')"],
                'maternal_health_episodes_status_check' => ['maternal_health_episodes', "status IN ('active', 'completed', 'ended')"],
                'maternal_health_episodes_ended_check' => ['maternal_health_episodes', "(status = 'active') = (ended_on IS NULL)"],
            ] as $name => [$table, $rule]) {
                DB::statement("ALTER TABLE {$table} ADD CONSTRAINT {$name} CHECK ({$rule})");
            }
        }
    }

    public function down(): void
    {
        foreach (['maternal_health_episodes', 'preventive_health_plans', 'health_measurements', 'health_monitoring_plans'] as $table) {
            Schema::dropIfExists($table);
        }
    }

    private function base(Blueprint $table, string $status): void
    {
        $table->uuid('id')->primary();
        $table->foreignUuid('patient_id')->constrained()->restrictOnDelete();
        $table->foreignUuid('workspace_id')->index()->constrained()->restrictOnDelete();
        $table->string('status', 16)->default($status);
        $table->unsignedInteger('version')->default(1);
        $table->timestamps();
    }
};
