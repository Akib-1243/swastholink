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
        Schema::create('diagnostic_reports', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('record_id')->unique()->constrained('patient_records')->restrictOnDelete();
            $table->string('title', 255);
            $table->text('conclusion')->nullable();
            $table->string('report_status', 32);
            $table->timestamp('issued_at')->nullable();
            $table->timestamps();
        });
        Schema::create('diagnostic_result_items', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('report_id')->constrained('diagnostic_reports')->restrictOnDelete();
            $table->foreignUuid('observation_id')->index()->constrained('observations')->restrictOnDelete();
            $table->unique(['report_id', 'observation_id']);
        });

        Schema::create('external_systems', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->string('name', 150);
            $table->string('system_key', 64);
            $table->string('adapter_type', 32);
            $table->string('status', 32);
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->unique(['workspace_id', 'system_key']);
        });
        Schema::create('external_patient_mappings', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('external_system_id')->constrained('external_systems')->restrictOnDelete();
            $table->string('external_patient_key', 128);
            $table->foreignUuid('patient_id')->index()->constrained('patients')->restrictOnDelete();
            $table->string('status', 32);
            $table->timestamps();
            $table->unique(['external_system_id', 'external_patient_key']);
        });
        Schema::create('system_connections', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('external_system_id')->index()->constrained('external_systems')->restrictOnDelete();
            $table->foreignUuid('workspace_id')->index()->constrained('workspaces')->restrictOnDelete();
            // A digest of the secret the external system sends. The secret itself is never stored.
            $table->char('credential_hash', 64)->nullable()->unique();
            $table->string('status', 32);
            $table->string('allowed_direction', 16);
            $table->timestamp('activated_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();
        });

        Schema::create('exchange_transactions', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('connection_id')->constrained('system_connections')->restrictOnDelete();
            $table->string('direction', 16);
            $table->string('idempotency_key', 128);
            $table->char('payload_digest', 64);
            // Encrypted, and kept for a short time only while a retry can still help.
            $table->text('payload')->nullable();
            $table->string('status', 32);
            $table->string('error_code', 64)->nullable();
            $table->unsignedInteger('attempts')->default(0);
            $table->uuid('correlation_id');
            $table->timestamp('received_at');
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->unique(['connection_id', 'direction', 'idempotency_key']);
            $table->index(['connection_id', 'received_at']);
        });
        Schema::create('source_records', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('external_system_id')->constrained('external_systems')->restrictOnDelete();
            $table->foreignUuid('exchange_id')->index()->constrained('exchange_transactions')->restrictOnDelete();
            $table->string('resource_type', 64);
            $table->string('external_id', 64);
            $table->string('external_version', 64);
            $table->foreignUuid('record_id')->unique()->constrained('patient_records')->restrictOnDelete();
            $table->char('payload_digest', 64);
            $table->string('mapping_version', 32);
            $table->timestamp('imported_at');
            $table->unique(['external_system_id', 'resource_type', 'external_id', 'external_version'], 'source_records_resource_unique');
        });
        Schema::create('transformation_outcomes', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('exchange_id')->index()->constrained('exchange_transactions')->restrictOnDelete();
            $table->unsignedInteger('attempt');
            $table->string('resource_type', 64);
            $table->string('external_id', 64)->nullable();
            $table->string('status', 32);
            $table->string('mapping_version', 32);
            $table->string('error_code', 64)->nullable();
            $table->foreignUuid('record_id')->nullable()->constrained('patient_records')->restrictOnDelete();
            $table->timestamp('created_at');
        });
        Schema::create('sync_runs', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('connection_id')->constrained('system_connections')->restrictOnDelete();
            $table->string('status', 32);
            $table->string('cursor_before', 64)->nullable();
            $table->string('cursor_after', 64)->nullable();
            $table->unsignedInteger('exchange_count')->default(0);
            $table->unsignedInteger('imported_count')->default(0);
            $table->timestamp('started_at');
            $table->timestamp('finished_at')->nullable();
            $table->index(['connection_id', 'started_at']);
        });

        if (DB::getDriverName() === 'pgsql') {
            foreach ([
                ['diagnostic_reports', 'report_status', "'preliminary', 'final'"],
                ['external_systems', 'status', "'active', 'disabled'"],
                ['external_systems', 'adapter_type', "'fhir_r4'"],
                ['external_patient_mappings', 'status', "'verified', 'revoked'"],
                ['system_connections', 'status', "'pending', 'active', 'revoked'"],
                ['system_connections', 'allowed_direction', "'inbound'"],
                ['exchange_transactions', 'status', "'received', 'completed', 'rejected', 'failed'"],
                ['transformation_outcomes', 'status', "'matched', 'created', 'duplicate', 'rejected'"],
                ['sync_runs', 'status', "'running', 'completed', 'failed'"],
            ] as [$table, $column, $values]) {
                DB::statement("ALTER TABLE {$table} ADD CONSTRAINT {$table}_{$column}_check CHECK ({$column} IN ({$values}))");
            }
            // One system has one open connection, so revoking it really stops the system.
            DB::statement("CREATE UNIQUE INDEX system_connections_open_unique ON system_connections (external_system_id) WHERE status <> 'revoked'");
            DB::statement("ALTER TABLE system_connections ADD CONSTRAINT system_connections_credential_check CHECK (status <> 'active' OR credential_hash IS NOT NULL)");
        }
    }

    public function down(): void
    {
        foreach (['sync_runs', 'transformation_outcomes', 'source_records', 'exchange_transactions', 'system_connections',
            'external_patient_mappings', 'external_systems', 'diagnostic_result_items', 'diagnostic_reports'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
