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
        Schema::create('devices', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('label', 80);
            $table->unsignedInteger('sign_in_count')->default(1);
            $table->timestamp('last_seen_at');
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'label']);
        });

        Schema::create('temporary_access_grants', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('user_id')->constrained('users')->restrictOnDelete();
            $table->string('capability_code', 100);
            $table->foreignUuid('granted_by')->constrained('users')->restrictOnDelete();
            $table->string('reason_code', 64);
            $table->timestamp('expires_at');
            $table->timestamp('ended_at')->nullable();
            $table->foreignUuid('ended_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->index(['user_id', 'expires_at']);
            $table->index(['workspace_id', 'created_at']);
        });

        Schema::create('break_glass_accesses', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('user_id')->constrained('users')->restrictOnDelete();
            $table->string('reason_code', 64);
            $table->text('justification');
            $table->timestamp('expires_at');
            $table->timestamp('ended_at')->nullable();
            $table->foreignUuid('ended_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->index(['user_id', 'expires_at']);
            $table->index(['workspace_id', 'created_at']);
        });

        Schema::create('departments', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->constrained('organizations')->restrictOnDelete();
            $table->string('name', 150);
            $table->string('code', 32);
            $table->string('status', 32)->default('active');
            $table->timestamps();
            $table->unique(['organization_id', 'code']);
        });

        Schema::create('audit_checkpoints', function (Blueprint $table): void {
            $table->date('day')->primary();
            $table->unsignedInteger('event_count');
            $table->char('digest', 64);
            $table->timestamp('created_at');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE departments ADD CONSTRAINT departments_status_check CHECK (status IN ('active', 'inactive'))");
            DB::statement('CREATE TRIGGER preserve_audit_checkpoints BEFORE UPDATE OR DELETE ON audit_checkpoints FOR EACH ROW EXECUTE FUNCTION reject_evidence_change()');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_checkpoints');
        Schema::dropIfExists('departments');
        Schema::dropIfExists('break_glass_accesses');
        Schema::dropIfExists('temporary_access_grants');
        Schema::dropIfExists('devices');
    }
};
