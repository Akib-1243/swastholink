<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The Governance tables the state changes need.
 *
 * The designed data dictionary (SL-DB-210, SL-DB-213, SL-DB-214, SL-DB-216,
 * SL-DB-218, SL-DB-219, SL-DB-277) describes the governance policies, quality
 * events, corrective actions, risk register, incidents, complaints and
 * disputes that the Governance module owns.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('governance_policies', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            // A policy may belong to one workspace or to the whole platform.
            $table->foreignUuid('workspace_id')->nullable()->constrained('workspaces')->restrictOnDelete();
            $table->string('policy_key', 100);
            $table->string('release', 32);
            $table->string('title', 200);
            $table->foreignUuid('document_id')->nullable()->constrained('documents')->restrictOnDelete();
            $table->foreignUuid('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('effective_from')->nullable();
            $table->date('review_on')->nullable();
            $table->string('status', 16)->default('draft');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['workspace_id', 'policy_key']);
            $table->index(['approved_by']);
            $table->index(['document_id']);
        });

        Schema::create('quality_events', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->string('category', 64);
            $table->string('title', 200);
            $table->text('details')->nullable();
            $table->timestampTz('occurred_at');
            $table->foreignUuid('reported_by')->constrained('users')->restrictOnDelete();
            $table->string('status', 16)->default('open');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['reported_by']);
            $table->index(['workspace_id']);
        });

        Schema::create('incidents', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->nullable()->constrained('workspaces')->restrictOnDelete();
            $table->string('incident_number', 32);
            $table->string('category', 16);
            $table->string('severity', 16);
            $table->string('title', 200);
            // The details are encrypted before they are stored.
            $table->text('details_encrypted');
            $table->timestampTz('occurred_at');
            $table->timestampTz('detected_at');
            $table->foreignUuid('reported_by')->constrained('users')->restrictOnDelete();
            $table->foreignUuid('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampTz('authority_notified_at')->nullable();
            $table->timestampTz('people_notified_at')->nullable();
            $table->timestampTz('closed_at')->nullable();
            $table->string('status', 16)->default('open');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['owner_id']);
            $table->index(['reported_by']);
            $table->index(['workspace_id']);
        });

        Schema::create('risk_register', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->nullable()->constrained('workspaces')->restrictOnDelete();
            $table->string('title', 200);
            $table->text('description');
            $table->unsignedSmallInteger('likelihood');
            $table->unsignedSmallInteger('impact');
            $table->foreignUuid('owner_id')->constrained('users')->restrictOnDelete();
            $table->text('treatment')->nullable();
            $table->date('review_on')->nullable();
            $table->string('status', 16)->default('open');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['owner_id']);
            $table->index(['workspace_id']);
        });

        Schema::create('complaints', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->nullable()->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('submitted_by')->constrained('users')->restrictOnDelete();
            $table->foreignUuid('patient_id')->nullable()->constrained('patients')->restrictOnDelete();
            $table->string('complaint_number', 32);
            $table->string('category', 64);
            // The body is encrypted before it is stored.
            $table->text('body_encrypted');
            $table->foreignUuid('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampTz('answered_at')->nullable();
            $table->string('status', 16)->default('received');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['assigned_to']);
            $table->index(['patient_id']);
            $table->index(['submitted_by']);
            $table->index(['workspace_id']);
        });

        Schema::create('disputes', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('complaint_id')->nullable()->constrained('complaints')->restrictOnDelete();
            $table->foreignUuid('invoice_id')->nullable()->constrained('invoices')->restrictOnDelete();
            $table->foreignUuid('payment_id')->nullable()->constrained('payments')->restrictOnDelete();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('raised_by')->constrained('users')->restrictOnDelete();
            $table->text('details');
            $table->text('resolution')->nullable();
            $table->foreignUuid('decided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampTz('decided_at')->nullable();
            $table->string('status', 16)->default('open');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['complaint_id']);
            $table->index(['decided_by']);
            $table->index(['invoice_id']);
            $table->index(['payment_id']);
            $table->index(['raised_by']);
            $table->index(['workspace_id']);
        });

        Schema::create('corrective_actions', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            // The action answers exactly one thing.
            $table->foreignUuid('incident_id')->nullable()->constrained('incidents')->restrictOnDelete();
            $table->foreignUuid('quality_event_id')->nullable()->constrained('quality_events')->restrictOnDelete();
            $table->foreignUuid('risk_id')->nullable()->constrained('risk_register')->restrictOnDelete();
            $table->string('title', 200);
            $table->foreignUuid('owner_id')->constrained('users')->restrictOnDelete();
            $table->date('due_on');
            $table->timestampTz('completed_at')->nullable();
            $table->foreignUuid('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 16)->default('open');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['incident_id']);
            $table->index(['quality_event_id']);
            $table->index(['risk_id']);
            $table->index(['owner_id']);
            $table->index(['verified_by']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE governance_policies ADD CONSTRAINT governance_policies_status_check CHECK (status IN ('draft', 'approved', 'retired'))");
            DB::statement('ALTER TABLE governance_policies ADD CONSTRAINT governance_policies_approval_check CHECK (status <> \'approved\' OR (approved_by IS NOT NULL AND effective_from IS NOT NULL))');

            DB::statement("ALTER TABLE quality_events ADD CONSTRAINT quality_events_status_check CHECK (status IN ('open', 'in_review', 'closed'))");

            DB::statement("ALTER TABLE incidents ADD CONSTRAINT incidents_category_check CHECK (category IN ('clinical', 'privacy', 'security', 'service', 'response'))");
            DB::statement("ALTER TABLE incidents ADD CONSTRAINT incidents_severity_check CHECK (severity IN ('low', 'medium', 'high', 'critical'))");
            DB::statement("ALTER TABLE incidents ADD CONSTRAINT incidents_status_check CHECK (status IN ('open', 'contained', 'closed'))");
            DB::statement('ALTER TABLE incidents ADD CONSTRAINT incidents_times_check CHECK (detected_at >= occurred_at AND (status = \'closed\') = (closed_at IS NOT NULL))');

            DB::statement("ALTER TABLE risk_register ADD CONSTRAINT risk_register_status_check CHECK (status IN ('open', 'accepted', 'reduced', 'closed'))");
            DB::statement('ALTER TABLE risk_register ADD CONSTRAINT risk_register_scores_check CHECK (likelihood BETWEEN 1 AND 5 AND impact BETWEEN 1 AND 5)');

            DB::statement("ALTER TABLE complaints ADD CONSTRAINT complaints_status_check CHECK (status IN ('received', 'in_review', 'answered', 'closed'))");

            DB::statement("ALTER TABLE disputes ADD CONSTRAINT disputes_status_check CHECK (status IN ('open', 'in_review', 'resolved', 'rejected'))");
            DB::statement('ALTER TABLE disputes ADD CONSTRAINT disputes_subject_check CHECK (num_nonnulls(complaint_id, invoice_id, payment_id) >= 1)');

            DB::statement("ALTER TABLE corrective_actions ADD CONSTRAINT corrective_actions_status_check CHECK (status IN ('open', 'done', 'verified', 'cancelled'))");
            DB::statement('ALTER TABLE corrective_actions ADD CONSTRAINT corrective_actions_subject_check CHECK (num_nonnulls(incident_id, quality_event_id, risk_id) = 1)');
            DB::statement('ALTER TABLE corrective_actions ADD CONSTRAINT corrective_actions_verifier_check CHECK (verified_by IS NULL OR verified_by <> owner_id)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('corrective_actions');
        Schema::dropIfExists('disputes');
        Schema::dropIfExists('complaints');
        Schema::dropIfExists('risk_register');
        Schema::dropIfExists('incidents');
        Schema::dropIfExists('quality_events');
        Schema::dropIfExists('governance_policies');
    }
};
