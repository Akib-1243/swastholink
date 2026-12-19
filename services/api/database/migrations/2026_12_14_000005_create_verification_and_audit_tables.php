<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('verification_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('subject_user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignUuid('organization_id')->nullable()->constrained('organizations')->cascadeOnDelete();
            $table->foreignUuid('professional_credential_id')->nullable()->constrained('professional_credentials')->nullOnDelete();
            $table->foreignUuid('requested_by')->constrained('users')->cascadeOnDelete();
            $table->foreignUuid('reviewer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 32)->default('submitted');
            $table->timestamp('decision_at')->nullable();
            $table->string('reason_code', 100)->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();

            $table->index(['status', 'created_at'], 'verif_status_created_idx');
            $table->index(['subject_user_id', 'status'], 'verif_subject_user_status_idx');
            $table->index(['organization_id', 'status'], 'verif_org_status_idx');
        });

        Schema::create('audit_events', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignUuid('workspace_id')->nullable()->constrained('workspaces')->nullOnDelete();
            $table->string('action', 120);
            $table->string('target_type', 80);
            $table->string('target_id', 120)->nullable();
            $table->string('outcome', 32);
            $table->uuid('correlation_id');
            $table->uuid('request_id')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('reason_code', 100)->nullable();
            $table->timestamp('occurred_at');

            $table->index(['actor_user_id', 'occurred_at'], 'audit_actor_occurred_idx');
            $table->index(['target_type', 'target_id', 'occurred_at'], 'audit_target_occurred_idx');
            $table->index('correlation_id');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE verification_requests ADD CONSTRAINT verif_subject_xor_check CHECK ((subject_user_id IS NOT NULL) <> (organization_id IS NOT NULL))');
            DB::statement("ALTER TABLE verification_requests ADD CONSTRAINT verif_status_check CHECK (status IN ('draft', 'submitted', 'approved', 'rejected'))");
            DB::statement('ALTER TABLE verification_requests ADD CONSTRAINT verif_reviewer_not_requester_check CHECK (reviewer_id IS NULL OR reviewer_id <> requested_by)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_events');
        Schema::dropIfExists('verification_requests');
    }
};
