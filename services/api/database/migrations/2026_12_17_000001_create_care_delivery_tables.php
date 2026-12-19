<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const array TABLES = ['care_programs', 'care_enrollments', 'care_episodes', 'care_coordination_cases', 'caregiver_assignments', 'care_visits', 'care_tasks',
        'home_care_plans', 'rehabilitation_sessions', 'care_escalations', 'care_transitions', 'follow_ups', 'patient_engagement_events', 'consultations'];

    public function up(): void
    {
        Schema::create('care_programs', function (Blueprint $table): void {
            $this->base($table, 'draft');
            $table->foreignUuid('workspace_id')->constrained()->restrictOnDelete();
            $table->string('name', 200);
            $table->text('description')->nullable();
            $table->string('condition_code', 64)->nullable();
            $table->unique(['workspace_id', 'name']);
        });
        Schema::create('care_enrollments', function (Blueprint $table): void {
            $this->base($table, 'active');
            $table->foreignUuid('program_id')->index()->constrained('care_programs')->restrictOnDelete();
            $table->foreignUuid('patient_id')->index()->constrained()->restrictOnDelete();
            $table->timestamp('enrolled_at');
            $table->timestamp('ended_at')->nullable();
            $table->string('end_reason_code', 64)->nullable();
        });
        Schema::create('care_episodes', function (Blueprint $table): void {
            $this->base($table, 'planned');
            $this->scope($table);
            $table->foreignUuid('enrollment_id')->nullable()->index()->constrained('care_enrollments')->restrictOnDelete();
            $table->foreignUuid('lead_professional_id')->nullable()->index()->constrained('professionals')->restrictOnDelete();
            $table->string('title', 200);
            $table->timestamp('starts_at');
            $table->timestamp('ends_at')->nullable();
        });
        Schema::create('care_coordination_cases', function (Blueprint $table): void {
            $this->base($table, 'open');
            $this->scope($table);
            $table->foreignUuid('episode_id')->nullable()->index()->constrained('care_episodes')->restrictOnDelete();
            $table->foreignUuid('coordinator_id')->index()->constrained('users')->restrictOnDelete();
            $table->text('summary')->nullable();
            $table->timestamp('closed_at')->nullable();
        });
        Schema::create('caregiver_assignments', function (Blueprint $table): void {
            $this->base($table, 'active');
            $this->episode($table);
            $table->foreignUuid('caregiver_user_id')->index()->constrained('users')->restrictOnDelete();
            $table->string('role_code', 64);
            $table->date('starts_on');
            $table->date('ends_on')->nullable();
        });
        Schema::create('care_visits', function (Blueprint $table): void {
            $this->base($table, 'planned');
            $this->episode($table);
            $table->foreignUuid('professional_id')->index()->constrained()->restrictOnDelete();
            $table->timestamp('scheduled_at');
            $table->timestamp('arrived_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->foreignUuid('encounter_id')->nullable()->unique()->constrained('encounters')->restrictOnDelete();
        });
        Schema::create('care_tasks', function (Blueprint $table): void {
            $this->base($table, 'open');
            $this->episode($table);
            $table->foreignUuid('assigned_to')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('title', 200);
            $table->text('details')->nullable();
            $table->timestamp('due_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->foreignUuid('completed_by')->nullable()->index()->constrained('users')->restrictOnDelete();
            $table->index(['assigned_to', 'status', 'due_at']);
        });
        Schema::create('home_care_plans', function (Blueprint $table): void {
            $this->base($table, 'draft');
            $this->episode($table);
            $table->text('access_notes_encrypted')->nullable();
            $table->text('instructions')->nullable();
        });
        Schema::create('rehabilitation_sessions', function (Blueprint $table): void {
            $this->base($table, 'planned');
            $table->foreignUuid('episode_id')->constrained('care_episodes')->restrictOnDelete();
            $table->foreignUuid('professional_id')->index()->constrained()->restrictOnDelete();
            $table->timestamp('scheduled_at');
            $table->unsignedSmallInteger('session_number');
            $table->foreignUuid('note_record_id')->nullable()->index()->constrained('patient_records')->restrictOnDelete();
            $table->unique(['episode_id', 'session_number']);
        });
        Schema::create('care_escalations', function (Blueprint $table): void {
            $this->base($table, 'open');
            $this->episode($table);
            $table->string('reason_code', 64);
            $table->string('severity', 16);
            $table->foreignUuid('raised_by')->nullable()->index()->constrained('users')->restrictOnDelete();
            $table->foreignUuid('assigned_to')->nullable()->index()->constrained('users')->restrictOnDelete();
            $table->timestamp('raised_at');
            $table->timestamp('acknowledged_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
        });
        Schema::create('care_transitions', function (Blueprint $table): void {
            $this->base($table, 'requested');
            $this->episode($table);
            $table->foreignUuid('from_workspace_id')->index()->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('to_workspace_id')->index()->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('requested_by')->index()->constrained('users')->restrictOnDelete();
            $table->foreignUuid('answered_by')->nullable()->index()->constrained('users')->restrictOnDelete();
            $table->timestamp('answered_at')->nullable();
        });
        Schema::create('follow_ups', function (Blueprint $table): void {
            $this->base($table, 'due');
            $table->foreignUuid('patient_id')->index()->constrained()->restrictOnDelete();
            $table->foreignUuid('workspace_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('episode_id')->nullable()->index()->constrained('care_episodes')->restrictOnDelete();
            $table->foreignUuid('source_encounter_id')->nullable()->index()->constrained('encounters')->restrictOnDelete();
            $table->foreignUuid('appointment_id')->nullable()->index()->constrained('appointments')->restrictOnDelete();
            $table->text('reason')->nullable();
            $table->date('due_on');
            $table->timestamp('reminded_at')->nullable();
            $table->index(['workspace_id', 'status', 'due_on']);
        });
        Schema::create('patient_engagement_events', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('workspace_id')->index()->constrained()->restrictOnDelete();
            $table->string('channel', 16);
            $table->string('event_type', 64);
            $table->timestamp('occurred_at');
            $table->foreignUuid('recorded_by')->nullable()->index()->constrained('users')->restrictOnDelete();
            $table->timestamp('created_at')->nullable();
            $table->index(['patient_id', 'occurred_at']);
        });
        Schema::create('consultations', function (Blueprint $table): void {
            $this->base($table, 'in_progress');
            $table->foreignUuid('appointment_id')->nullable()->index()->constrained('appointments')->restrictOnDelete();
            $table->foreignUuid('encounter_id')->unique()->constrained('encounters')->restrictOnDelete();
            $table->string('modality', 16);
        });

        DB::statement("CREATE UNIQUE INDEX care_enrollments_active_unique ON care_enrollments (program_id, patient_id) WHERE status = 'active'");
        DB::statement("CREATE UNIQUE INDEX caregiver_assignments_active_unique ON caregiver_assignments (episode_id, caregiver_user_id) WHERE status = 'active'");
        DB::statement("CREATE UNIQUE INDEX home_care_plans_open_unique ON home_care_plans (episode_id) WHERE status <> 'ended'");
        DB::statement("CREATE UNIQUE INDEX consultations_appointment_unique ON consultations (appointment_id) WHERE appointment_id IS NOT NULL AND status <> 'cancelled'");

        if (DB::getDriverName() === 'pgsql') {
            foreach ([
                'care_programs_status_check' => ['care_programs', "status IN ('draft', 'active', 'closed')"],
                'care_enrollments_status_check' => ['care_enrollments', "status IN ('active', 'completed', 'withdrawn')"],
                'care_enrollments_ended_check' => ['care_enrollments', "(status = 'active') = (ended_at IS NULL)"],
                'care_episodes_status_check' => ['care_episodes', "status IN ('planned', 'active', 'on_hold', 'completed', 'cancelled')"],
                'care_episodes_times_check' => ['care_episodes', 'ends_at >= starts_at'],
                'care_coordination_cases_status_check' => ['care_coordination_cases', "status IN ('open', 'closed')"],
                'care_coordination_cases_closed_check' => ['care_coordination_cases', "(status = 'closed') = (closed_at IS NOT NULL)"],
                'caregiver_assignments_status_check' => ['caregiver_assignments', "status IN ('active', 'ended')"],
                'caregiver_assignments_dates_check' => ['caregiver_assignments', 'ends_on >= starts_on'],
                'care_visits_status_check' => ['care_visits', "status IN ('planned', 'in_progress', 'completed', 'missed', 'cancelled')"],
                'care_visits_times_check' => ['care_visits', 'finished_at >= arrived_at'],
                'care_tasks_status_check' => ['care_tasks', "status IN ('open', 'done', 'cancelled')"],
                'care_tasks_completed_check' => ['care_tasks', "(status = 'done') = (completed_at IS NOT NULL)"],
                'home_care_plans_status_check' => ['home_care_plans', "status IN ('draft', 'active', 'ended')"],
                'rehabilitation_sessions_status_check' => ['rehabilitation_sessions', "status IN ('planned', 'completed', 'missed', 'cancelled')"],
                'care_escalations_status_check' => ['care_escalations', "status IN ('open', 'acknowledged', 'resolved')"],
                'care_escalations_severity_check' => ['care_escalations', "severity IN ('low', 'medium', 'high')"],
                'care_escalations_resolved_check' => ['care_escalations', "(status = 'resolved') = (resolved_at IS NOT NULL)"],
                'care_transitions_status_check' => ['care_transitions', "status IN ('requested', 'accepted', 'declined', 'completed', 'cancelled')"],
                'care_transitions_workspaces_check' => ['care_transitions', 'from_workspace_id <> to_workspace_id'],
                'follow_ups_status_check' => ['follow_ups', "status IN ('due', 'booked', 'completed', 'missed', 'cancelled')"],
                'patient_engagement_events_channel_check' => ['patient_engagement_events', "channel IN ('in_app', 'email', 'sms', 'phone', 'visit')"],
                'consultations_status_check' => ['consultations', "status IN ('in_progress', 'completed', 'cancelled')"],
                'consultations_modality_check' => ['consultations', "modality IN ('in_person', 'video', 'home')"],
            ] as $name => [$table, $rule]) {
                DB::statement("ALTER TABLE {$table} ADD CONSTRAINT {$name} CHECK ({$rule})");
            }
            DB::statement('CREATE TRIGGER preserve_patient_engagement_events BEFORE UPDATE OR DELETE ON patient_engagement_events FOR EACH ROW EXECUTE FUNCTION reject_evidence_change()');
        }
    }

    public function down(): void
    {
        foreach (array_reverse(self::TABLES) as $table) {
            Schema::dropIfExists($table);
        }
    }

    private function base(Blueprint $table, string $status): void
    {
        $table->uuid('id')->primary();
        $table->string('status', 16)->default($status);
        $table->unsignedInteger('version')->default(1);
        $table->timestamps();
    }

    private function scope(Blueprint $table): void
    {
        $table->foreignUuid('patient_id')->index()->constrained()->restrictOnDelete();
        $table->foreignUuid('workspace_id')->index()->constrained()->restrictOnDelete();
    }

    private function episode(Blueprint $table): void
    {
        $table->foreignUuid('episode_id')->index()->constrained('care_episodes')->restrictOnDelete();
    }
};
