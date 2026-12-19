<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The Intelligence tables the state changes need.
 *
 * The designed data dictionary (SL-DB-191, SL-DB-192, SL-DB-193, SL-DB-194,
 * SL-DB-195) describes the conversations, messages, assisted tasks, assisted
 * workflows and knowledge sources that the Intelligence module owns.
 *
 * The `ai_workflows` table already exists for the synthetic assistant demo and
 * has a different shape, so the designed workflow lives beside it as
 * `ai_workflow_definitions`.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_conversations', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('owner_id')->constrained('users')->restrictOnDelete();
            $table->foreignUuid('patient_id')->nullable()->constrained('patients')->restrictOnDelete();
            $table->foreignUuid('workspace_id')->nullable()->constrained('workspaces')->restrictOnDelete();
            $table->string('title', 200)->nullable();
            $table->string('status', 16)->default('active');
            $table->timestampTz('expires_at');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['owner_id', 'created_at']);
            $table->index(['patient_id']);
            $table->index(['workspace_id']);
        });

        Schema::create('ai_messages', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('conversation_id')->constrained('ai_conversations')->restrictOnDelete();
            $table->unsignedInteger('position');
            $table->foreignUuid('ai_request_id')->nullable()->constrained('ai_requests')->restrictOnDelete();
            $table->string('role', 16);
            // The body is encrypted before it is stored.
            $table->text('body_encrypted');
            $table->timestamps();
            $table->unique(['conversation_id', 'position']);
            $table->index(['ai_request_id']);
        });

        Schema::create('ai_tasks', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('ai_request_id')->constrained('ai_requests')->restrictOnDelete();
            $table->foreignUuid('workspace_id')->nullable()->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title', 200);
            $table->string('status', 16)->default('proposed');
            $table->foreignUuid('decided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampTz('decided_at')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['ai_request_id']);
            $table->index(['assigned_to']);
            $table->index(['decided_by']);
            $table->index(['workspace_id']);
        });

        // The designed workflow, beside the synthetic `ai_workflows` demo table.
        Schema::create('ai_workflow_definitions', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->nullable()->constrained('workspaces')->restrictOnDelete();
            $table->string('workflow_key', 100);
            $table->string('release', 32);
            $table->jsonb('definition');
            $table->foreignUuid('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 16)->default('draft');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['workspace_id']);
            $table->index(['approved_by']);
        });

        Schema::create('knowledge_sources', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->nullable()->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('document_id')->constrained('documents')->restrictOnDelete();
            $table->string('title', 200);
            $table->string('release', 32);
            $table->foreignUuid('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampTz('reviewed_at')->nullable();
            $table->date('review_due_on')->nullable();
            $table->string('status', 16)->default('draft');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->unique(['document_id', 'release']);
            $table->index(['reviewed_by']);
            $table->index(['workspace_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE ai_conversations ADD CONSTRAINT ai_conversations_status_check CHECK (status IN ('active', 'archived'))");
            DB::statement('ALTER TABLE ai_messages ADD CONSTRAINT ai_messages_role_check CHECK (role IN (\'user\', \'assistant\'))');
            DB::statement("ALTER TABLE ai_tasks ADD CONSTRAINT ai_tasks_status_check CHECK (status IN ('proposed', 'accepted', 'rejected', 'done'))");
            DB::statement("ALTER TABLE ai_workflow_definitions ADD CONSTRAINT ai_workflow_definitions_status_check CHECK (status IN ('draft', 'approved', 'retired'))");
            DB::statement('ALTER TABLE ai_workflow_definitions ADD CONSTRAINT ai_workflow_definitions_approval_check CHECK (status <> \'approved\' OR approved_by IS NOT NULL)');
            DB::statement("ALTER TABLE knowledge_sources ADD CONSTRAINT knowledge_sources_status_check CHECK (status IN ('draft', 'approved', 'retired'))");
            DB::statement('ALTER TABLE knowledge_sources ADD CONSTRAINT knowledge_sources_review_check CHECK (status <> \'approved\' OR reviewed_by IS NOT NULL)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('knowledge_sources');
        Schema::dropIfExists('ai_workflow_definitions');
        Schema::dropIfExists('ai_tasks');
        Schema::dropIfExists('ai_messages');
        Schema::dropIfExists('ai_conversations');
    }
};
