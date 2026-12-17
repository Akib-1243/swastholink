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
        Schema::create('conditions', function (Blueprint $table): void {
            $this->entryColumns($table);
            $this->codeColumns($table);
            $table->date('onset_on')->nullable();
            $table->date('resolved_on')->nullable();
            $table->string('clinical_status', 16);
        });
        Schema::create('procedures', function (Blueprint $table): void {
            $this->entryColumns($table);
            $this->encounterColumn($table);
            $this->codeColumns($table);
            $table->timestamp('performed_at');
            $table->foreignUuid('performed_by')->nullable()->index()->constrained('professionals')->restrictOnDelete();
            $table->text('outcome')->nullable();
            $table->string('status', 16);
        });
        Schema::create('immunizations', function (Blueprint $table): void {
            $this->entryColumns($table);
            $this->encounterColumn($table);
            $table->string('vaccine_code_system', 32);
            $table->string('vaccine_code', 64);
            $table->string('display', 255);
            $table->unsignedSmallInteger('dose_number')->nullable();
            $table->string('lot_number', 64)->nullable();
            $table->timestamp('administered_at');
            $table->foreignUuid('administered_by')->nullable()->index()->constrained('professionals')->restrictOnDelete();
            $table->string('site_code', 32)->nullable();
            $table->string('route_code', 32)->nullable();
            $table->string('status', 16);
        });
        Schema::create('care_plans', function (Blueprint $table): void {
            $this->entryColumns($table);
            $table->string('title', 200);
            $table->text('goal_text');
            $table->date('starts_on');
            $table->date('ends_on')->nullable();
            $table->string('status', 16)->default('draft');
        });
        Schema::create('referrals', function (Blueprint $table): void {
            $this->entryColumns($table);
            $this->encounterColumn($table);
            $table->foreignUuid('referring_professional_id')->index()->constrained('professionals')->restrictOnDelete();
            $table->foreignUuid('recipient_workspace_id')->nullable()->index()->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('recipient_professional_id')->nullable()->index()->constrained('professionals')->restrictOnDelete();
            $table->string('recipient_name', 200)->nullable();
            $table->foreignUuid('specialty_id')->nullable()->index()->constrained('specialties')->restrictOnDelete();
            $table->string('urgency', 16);
            $table->text('reason');
            $table->string('status', 16)->default('sent');
            $table->timestamp('answered_at')->nullable();
            $table->foreignUuid('appointment_id')->nullable()->index()->constrained('appointments')->restrictOnDelete();
            $table->unsignedInteger('version')->default(1);
        });

        if (DB::getDriverName() === 'pgsql') {
            foreach ([
                'conditions_code_check' => ['conditions', '(code IS NULL) = (code_system IS NULL)'],
                'conditions_dates_check' => ['conditions', 'resolved_on >= onset_on'],
                'conditions_status_check' => ['conditions', "clinical_status IN ('active', 'inactive', 'resolved')"],
                'procedures_code_check' => ['procedures', '(code IS NULL) = (code_system IS NULL)'],
                'procedures_status_check' => ['procedures', "status IN ('completed', 'stopped')"],
                'immunizations_dose_check' => ['immunizations', 'dose_number > 0'],
                'immunizations_status_check' => ['immunizations', "status IN ('completed', 'not_done')"],
                'care_plans_dates_check' => ['care_plans', 'ends_on >= starts_on'],
                'care_plans_status_check' => ['care_plans', "status IN ('draft', 'active', 'on_hold', 'completed', 'cancelled')"],
                'referrals_recipient_check' => ['referrals', 'num_nonnulls(recipient_workspace_id, recipient_professional_id, recipient_name) >= 1'],
                'referrals_urgency_check' => ['referrals', "urgency IN ('routine', 'urgent', 'emergency')"],
                'referrals_status_check' => ['referrals', "status IN ('sent', 'accepted', 'declined', 'completed', 'cancelled')"],
            ] as $name => [$table, $rule]) {
                DB::statement("ALTER TABLE {$table} ADD CONSTRAINT {$name} CHECK ({$rule})");
            }
        }
    }

    public function down(): void
    {
        foreach (['referrals', 'care_plans', 'immunizations', 'procedures', 'conditions'] as $table) {
            Schema::dropIfExists($table);
        }
    }

    private function entryColumns(Blueprint $table): void
    {
        $table->uuid('id')->primary();
        $table->foreignUuid('record_id')->unique()->constrained('patient_records')->restrictOnDelete();
        $table->timestamps();
    }

    private function encounterColumn(Blueprint $table): void
    {
        $table->foreignUuid('encounter_id')->nullable()->index()->constrained('encounters')->restrictOnDelete();
    }

    private function codeColumns(Blueprint $table): void
    {
        $table->string('code_system', 32)->nullable();
        $table->string('code', 64)->nullable();
        $table->string('display', 255);
    }
};
