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
        Schema::create('medication_catalog', function (Blueprint $table): void {
            $this->base($table, 'active');
            $table->string('code_system', 32);
            $table->string('code', 64);
            $table->string('generic_name', 255)->index();
            $table->string('brand_name', 255)->nullable();
            $table->string('strength', 120)->nullable();
            $table->string('form', 120)->nullable();
            $table->string('route_code', 32)->nullable();
            $table->string('manufacturer', 200)->nullable();
            $table->boolean('prescription_required')->default(false);
            $table->boolean('is_antibiotic')->default(false);
            $table->boolean('is_controlled')->default(false);
            $table->string('release', 32);
            $table->unique(['code_system', 'code']);
        });
        Schema::table('prescriptions', function (Blueprint $table): void {
            $table->date('valid_until')->nullable();
        });
        Schema::create('prescription_items', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('prescription_id')->constrained()->restrictOnDelete();
            $table->unsignedSmallInteger('position');
            $table->foreignUuid('medication_id')->nullable()->index()->constrained('medication_catalog')->restrictOnDelete();
            $table->string('medication_name', 255);
            $table->decimal('dose_quantity', 18, 6)->nullable();
            $table->string('dose_unit', 32)->nullable();
            $table->string('dose_text', 255);
            $table->string('route_code', 32)->nullable();
            $table->string('frequency_text', 255);
            $table->boolean('as_needed')->default(false);
            $table->unsignedSmallInteger('duration_days')->nullable();
            $table->decimal('quantity', 18, 6)->nullable();
            $table->string('quantity_unit', 32)->nullable();
            $table->unsignedSmallInteger('refills_allowed')->default(0);
            $table->boolean('substitution_allowed')->default(false);
            $table->text('instructions')->nullable();
            $table->timestamps();
            $table->unique(['prescription_id', 'position']);
        });
        Schema::create('medication_dispenses', function (Blueprint $table): void {
            $this->base($table, 'completed');
            $table->foreignUuid('prescription_item_id')->nullable()->index()->constrained()->restrictOnDelete();
            $table->foreignUuid('patient_id')->index()->constrained()->restrictOnDelete();
            $table->foreignUuid('workspace_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('dispensed_by')->index()->constrained('users')->restrictOnDelete();
            $table->foreignUuid('medication_id')->index()->constrained('medication_catalog')->restrictOnDelete();
            $table->decimal('quantity', 18, 6);
            $table->string('unit', 32);
            $table->timestamp('dispensed_at');
            $table->string('idempotency_key', 128);
            $table->unique(['workspace_id', 'idempotency_key']);
        });
        Schema::create('medication_administrations', function (Blueprint $table): void {
            $this->base($table, 'scheduled');
            $table->foreignUuid('prescription_item_id')->index()->constrained()->restrictOnDelete();
            $table->foreignUuid('administered_by')->index()->constrained('users')->restrictOnDelete();
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('administered_at')->nullable();
            $table->string('dose_text', 255);
            $table->string('reason_code', 64)->nullable();
        });
        Schema::create('medication_reconciliations', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('record_id')->unique()->constrained('patient_records')->restrictOnDelete();
            $table->foreignUuid('encounter_id')->nullable()->index()->constrained('encounters')->restrictOnDelete();
            $table->foreignUuid('reviewer_id')->index()->constrained('professionals')->restrictOnDelete();
            $table->string('point', 16);
            $table->timestamp('reconciled_at')->nullable();
            $table->string('status', 16)->default('draft');
            $table->timestamps();
        });
        Schema::create('medication_reconciliation_items', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('reconciliation_id')->index()->constrained('medication_reconciliations')->restrictOnDelete();
            $table->foreignUuid('prescription_item_id')->nullable()->index()->constrained()->restrictOnDelete();
            $table->string('medication_name', 255);
            $table->string('dose_text', 255)->nullable();
            $table->string('source', 16);
            $table->string('decision', 16);
            $table->text('reason')->nullable();
            $table->timestamps();
        });
        Schema::create('medication_safety_reviews', function (Blueprint $table): void {
            $this->base($table, 'open');
            $table->foreignUuid('prescription_id')->index()->constrained()->restrictOnDelete();
            $table->foreignUuid('prescription_item_id')->nullable()->index()->constrained()->restrictOnDelete();
            $table->string('alert_code', 64);
            $table->string('severity', 16);
            $table->foreignUuid('reviewer_id')->nullable()->index()->constrained('users')->restrictOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('override_reason')->nullable();
        });
        Schema::create('refill_requests', function (Blueprint $table): void {
            $this->base($table, 'requested');
            $table->foreignUuid('prescription_item_id')->index()->constrained()->restrictOnDelete();
            $table->foreignUuid('requested_by')->index()->constrained('users')->restrictOnDelete();
            $table->foreignUuid('pharmacy_workspace_id')->nullable()->index()->constrained('workspaces')->restrictOnDelete();
            $table->timestamp('requested_at');
            $table->foreignUuid('answered_by')->nullable()->index()->constrained('users')->restrictOnDelete();
            $table->timestamp('answered_at')->nullable();
            $table->string('reason_code', 64)->nullable();
        });
        Schema::create('medication_support_tasks', function (Blueprint $table): void {
            $this->base($table, 'due');
            $table->foreignUuid('episode_id')->index()->constrained('care_episodes')->restrictOnDelete();
            $table->foreignUuid('prescription_item_id')->constrained()->restrictOnDelete();
            $table->timestamp('due_at');
            $table->timestamp('confirmed_at')->nullable();
            $table->foreignUuid('confirmed_by')->nullable()->index()->constrained('users')->restrictOnDelete();
            $table->unique(['prescription_item_id', 'due_at']);
        });

        DB::statement("CREATE UNIQUE INDEX refill_requests_open_unique ON refill_requests (prescription_item_id) WHERE status = 'requested'");

        if (DB::getDriverName() === 'pgsql') {
            foreach ([
                'medication_catalog_status_check' => ['medication_catalog', "status IN ('active', 'retired')"],
                'prescription_items_position_check' => ['prescription_items', 'position > 0 AND refills_allowed >= 0'],
                'prescription_items_amounts_check' => ['prescription_items', 'quantity > 0 AND dose_quantity > 0 AND duration_days > 0'],
                'prescription_items_unit_check' => ['prescription_items', 'quantity IS NULL OR quantity_unit IS NOT NULL'],
                'medication_dispenses_status_check' => ['medication_dispenses', "status IN ('completed', 'returned', 'entered_in_error')"],
                'medication_dispenses_quantity_check' => ['medication_dispenses', 'quantity > 0'],
                'medication_administrations_status_check' => ['medication_administrations', "status IN ('scheduled', 'given', 'missed', 'refused', 'entered_in_error')"],
                'medication_administrations_given_check' => ['medication_administrations', "(status = 'given') = (administered_at IS NOT NULL) OR status = 'entered_in_error'"],
                'medication_reconciliations_status_check' => ['medication_reconciliations', "status IN ('draft', 'completed')"],
                'medication_reconciliations_completed_check' => ['medication_reconciliations', "(status = 'completed') = (reconciled_at IS NOT NULL)"],
                'medication_reconciliations_point_check' => ['medication_reconciliations', "point IN ('admission', 'transfer', 'discharge', 'visit')"],
                'medication_reconciliation_items_source_check' => ['medication_reconciliation_items', "source IN ('prescription', 'patient', 'other')"],
                'medication_reconciliation_items_decision_check' => ['medication_reconciliation_items', "decision IN ('continue', 'change', 'stop')"],
                'medication_safety_reviews_status_check' => ['medication_safety_reviews', "status IN ('open', 'accepted', 'overridden')"],
                'medication_safety_reviews_severity_check' => ['medication_safety_reviews', "severity IN ('information', 'warning', 'serious')"],
                'medication_safety_reviews_reason_check' => ['medication_safety_reviews', "status <> 'overridden' OR override_reason IS NOT NULL"],
                'medication_safety_reviews_reviewed_check' => ['medication_safety_reviews', "(status = 'open') = (reviewed_at IS NULL)"],
                'refill_requests_status_check' => ['refill_requests', "status IN ('requested', 'approved', 'declined', 'dispensed', 'cancelled')"],
                'medication_support_tasks_status_check' => ['medication_support_tasks', "status IN ('due', 'taken', 'missed', 'skipped')"],
                'medication_support_tasks_taken_check' => ['medication_support_tasks', "(status = 'taken') = (confirmed_at IS NOT NULL)"],
            ] as $name => [$table, $rule]) {
                DB::statement("ALTER TABLE {$table} ADD CONSTRAINT {$name} CHECK ({$rule})");
            }
        }
    }

    public function down(): void
    {
        foreach (['medication_support_tasks', 'refill_requests', 'medication_safety_reviews', 'medication_reconciliation_items', 'medication_reconciliations',
            'medication_administrations', 'medication_dispenses', 'prescription_items'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('prescriptions', function (Blueprint $table): void {
            $table->dropColumn('valid_until');
        });
        Schema::dropIfExists('medication_catalog');
    }

    private function base(Blueprint $table, string $status): void
    {
        $table->uuid('id')->primary();
        $table->string('status', 16)->default($status);
        $table->unsignedInteger('version')->default(1);
        $table->timestamps();
    }
};
