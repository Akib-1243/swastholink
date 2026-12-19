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
        Schema::table('patients', fn (Blueprint $table) => $table->unsignedInteger('version')->default(1));

        Schema::create('patient_connections', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained('patients')->restrictOnDelete();
            $table->foreignUuid('professional_id')->nullable()->constrained('professionals')->restrictOnDelete();
            $table->foreignUuid('workspace_id')->nullable()->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('requested_by')->constrained('users')->restrictOnDelete();
            $table->string('status', 32)->default('requested');
            $table->timestamp('responded_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->timestamps();
            $table->index(['patient_id', 'status']);
            $table->index(['professional_id', 'status']);
            $table->index(['workspace_id', 'status']);
        });

        Schema::create('patient_records', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained('patients')->restrictOnDelete();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->string('record_kind', 32);
            $table->foreignUuid('authored_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('source_kind', 32);
            $table->timestamp('event_at');
            $table->timestamp('recorded_at');
            $table->string('status', 32)->default('final');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            // Lets every clinical table prove that its record belongs to the same patient and workspace.
            $table->unique(['id', 'patient_id', 'workspace_id']);
            $table->index(['patient_id', 'event_at', 'id']);
        });

        Schema::create('patient_record_amendments', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('record_id')->constrained('patient_records')->restrictOnDelete();
            $table->foreignUuid('amended_by')->constrained('users')->restrictOnDelete();
            $table->string('reason_code', 32);
            $table->timestamp('previous_event_at');
            $table->string('previous_status', 32);
            $table->timestamp('amended_at');
            $table->index(['record_id', 'amended_at']);
        });

        Schema::create('consent_grants', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained('patients')->restrictOnDelete();
            $table->foreignUuid('requested_by')->constrained('users')->restrictOnDelete();
            // Empty until the patient agrees.
            $table->foreignUuid('grantor_user_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->foreignUuid('recipient_user_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->foreignUuid('recipient_workspace_id')->nullable()->constrained('workspaces')->restrictOnDelete();
            $table->string('purpose', 32);
            $table->string('status', 32);
            $table->timestamp('valid_from');
            $table->timestamp('valid_until');
            $table->timestamp('revoked_at')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['patient_id', 'status']);
            $table->index(['recipient_user_id', 'status']);
            $table->index(['recipient_workspace_id', 'status']);
        });

        Schema::create('consent_scopes', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('consent_id')->constrained('consent_grants')->cascadeOnDelete();
            $table->string('record_kind', 32)->nullable();
            $table->foreignUuid('record_id')->nullable()->constrained('patient_records')->restrictOnDelete();
            $table->string('action', 16);
            $table->unique(['consent_id', 'record_kind', 'action']);
            $table->unique(['consent_id', 'record_id', 'action']);
        });

        Schema::create('consent_events', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('consent_id')->constrained('consent_grants')->restrictOnDelete();
            $table->foreignUuid('actor_user_id')->constrained('users')->restrictOnDelete();
            $table->string('event_type', 32);
            $table->timestamp('occurred_at');
            $table->index(['consent_id', 'occurred_at']);
        });

        // One open connection, and one waiting consent request, for each patient and provider.
        foreach (['professional_id', 'workspace_id'] as $column) {
            DB::statement("CREATE UNIQUE INDEX patient_connections_open_{$column} ON patient_connections (patient_id, {$column}) WHERE status IN ('requested', 'accepted')");
        }
        foreach (['recipient_user_id', 'recipient_workspace_id'] as $column) {
            DB::statement("CREATE UNIQUE INDEX consent_grants_waiting_{$column} ON consent_grants (patient_id, {$column}) WHERE status = 'requested'");
        }

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE patient_connections ADD CONSTRAINT patient_connections_check CHECK (status IN ('requested', 'accepted', 'rejected', 'ended') AND num_nonnulls(professional_id, workspace_id) = 1)");
            DB::statement("ALTER TABLE patient_records ADD CONSTRAINT patient_records_status_check CHECK (status IN ('final', 'amended', 'entered_in_error'))");
            DB::statement("ALTER TABLE consent_grants ADD CONSTRAINT consent_grants_check CHECK (status IN ('requested', 'denied', 'active', 'revoked') AND num_nonnulls(recipient_user_id, recipient_workspace_id) = 1 AND valid_until > valid_from AND (status <> 'active' OR grantor_user_id IS NOT NULL) AND (status = 'revoked') = (revoked_at IS NOT NULL))");
            DB::statement("ALTER TABLE consent_scopes ADD CONSTRAINT consent_scopes_check CHECK (num_nonnulls(record_kind, record_id) = 1 AND action IN ('read', 'write'))");
            foreach (['consent_events', 'patient_record_amendments'] as $table) {
                DB::statement("CREATE TRIGGER preserve_{$table} BEFORE UPDATE OR DELETE ON {$table} FOR EACH ROW EXECUTE FUNCTION reject_evidence_change()");
            }
        }
    }

    public function down(): void
    {
        foreach (['consent_events', 'consent_scopes', 'consent_grants', 'patient_record_amendments', 'patient_records', 'patient_connections'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('patients', fn (Blueprint $table) => $table->dropColumn('version'));
    }
};
