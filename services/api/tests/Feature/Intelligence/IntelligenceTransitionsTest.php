<?php

declare(strict_types=1);

namespace Tests\Feature\Intelligence;

use App\Modules\Intelligence\AssistedTasks\Enums\AiTaskStatus;
use App\Modules\Intelligence\AssistedTasks\Models\AiTask;
use App\Modules\Intelligence\AssistedWorkflows\Enums\AiWorkflowStatus;
use App\Modules\Intelligence\AssistedWorkflows\Models\AiWorkflowDefinition;
use App\Modules\Intelligence\Conversations\Enums\AiConversationStatus;
use App\Modules\Intelligence\Conversations\Models\AiConversation;
use App\Modules\Intelligence\KnowledgeAccess\Enums\KnowledgeSourceStatus;
use App\Modules\Intelligence\KnowledgeAccess\Models\KnowledgeSource;
use App\Modules\Platform\Identity\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\Feature\Support\PlatformScenario;
use Tests\TestCase;

/**
 * The Intelligence state changes the owner approved.
 *
 * A conversation is archived by the person who started it. An assisted task is
 * accepted, rejected and completed. An assisted workflow is approved and
 * retired. A knowledge source is approved and retired.
 */
final class IntelligenceTransitionsTest extends TestCase
{
    use PlatformScenario;
    use RefreshDatabase;

    /** The patient the fixtures hang from. */
    private ?string $patient = null;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->createScenario();
    }

    // Conversations.

    public function test_a_conversation_is_archived_by_its_owner(): void
    {
        $conversation = $this->conversation();

        $this->as($this->owner)
            ->postJson("/api/v1/intelligence/conversations/{$conversation->id}/archive", ['version' => $conversation->version])
            ->assertOk()
            ->assertJsonPath('status', 'archived');

        $this->assertDatabaseHas('ai_conversations', ['id' => $conversation->id, 'status' => 'archived']);
    }

    public function test_someone_else_may_not_archive_a_conversation(): void
    {
        $conversation = $this->conversation();

        $this->as($this->member)
            ->postJson("/api/v1/intelligence/conversations/{$conversation->id}/archive", ['version' => $conversation->version])
            ->assertNotFound();
    }

    public function test_a_conversation_may_not_be_archived_twice(): void
    {
        $conversation = $this->archivedConversation();

        $this->as($this->owner)
            ->postJson("/api/v1/intelligence/conversations/{$conversation->id}/archive", ['version' => $conversation->version])
            ->assertStatus(409);
    }

    public function test_archiving_a_conversation_leaves_an_audit_record(): void
    {
        $conversation = $this->conversation();

        $this->as($this->owner)
            ->postJson("/api/v1/intelligence/conversations/{$conversation->id}/archive", ['version' => $conversation->version])
            ->assertOk();

        $this->assertDatabaseHas('audit_events', [
            'action' => 'ai.conversation.archive',
            'target_type' => 'ai_conversation',
            'target_id' => $conversation->id,
        ]);
    }

    // Assisted tasks.

    public function test_the_assignee_accepts_a_task(): void
    {
        $task = $this->task();

        $this->as($this->member)
            ->postJson("/api/v1/intelligence/assisted-tasks/{$task->id}/accept", ['version' => $task->version])
            ->assertOk()
            ->assertJsonPath('status', 'accepted');

        $this->assertDatabaseHas('ai_tasks', ['id' => $task->id, 'status' => 'accepted']);
    }

    public function test_someone_else_may_not_accept_a_task(): void
    {
        $task = $this->task();

        $this->as($this->owner)
            ->postJson("/api/v1/intelligence/assisted-tasks/{$task->id}/accept", ['version' => $task->version])
            ->assertForbidden();
    }

    public function test_a_manager_rejects_a_task(): void
    {
        $task = $this->task();

        $this->as($this->owner)
            ->postJson("/api/v1/intelligence/assisted-tasks/{$task->id}/reject", ['version' => $task->version])
            ->assertOk()
            ->assertJsonPath('status', 'rejected');
    }

    public function test_an_account_with_no_role_may_not_reject_a_task(): void
    {
        $task = $this->task();

        // The outsider cannot read the task, so it is not even found for them.
        $this->as($this->outsider)
            ->postJson("/api/v1/intelligence/assisted-tasks/{$task->id}/reject", ['version' => $task->version])
            ->assertNotFound();
    }

    public function test_the_assignee_completes_a_task(): void
    {
        $task = $this->acceptedTask();

        $this->as($this->member)
            ->postJson("/api/v1/intelligence/assisted-tasks/{$task->id}/complete", ['version' => $task->version])
            ->assertOk()
            ->assertJsonPath('status', 'done');
    }

    public function test_a_task_may_not_be_completed_before_it_is_accepted(): void
    {
        $task = $this->task();

        $this->as($this->member)
            ->postJson("/api/v1/intelligence/assisted-tasks/{$task->id}/complete", ['version' => $task->version])
            ->assertStatus(409);
    }

    public function test_a_task_may_not_be_accepted_twice(): void
    {
        $task = $this->acceptedTask();

        $this->as($this->member)
            ->postJson("/api/v1/intelligence/assisted-tasks/{$task->id}/accept", ['version' => $task->version])
            ->assertStatus(409);
    }

    public function test_accepting_a_task_leaves_an_audit_record(): void
    {
        $task = $this->task();

        $this->as($this->member)
            ->postJson("/api/v1/intelligence/assisted-tasks/{$task->id}/accept", ['version' => $task->version])
            ->assertOk();

        $this->assertDatabaseHas('audit_events', [
            'action' => 'ai.task.accept',
            'target_type' => 'ai_task',
            'target_id' => $task->id,
        ]);
    }

    // Assisted workflows.

    public function test_a_workflow_is_approved(): void
    {
        $workflow = $this->workflow();

        $this->as($this->owner)
            ->postJson("/api/v1/intelligence/assisted-workflows/{$workflow->id}/approve", ['version' => $workflow->version])
            ->assertOk()
            ->assertJsonPath('status', 'approved');

        $this->assertDatabaseHas('ai_workflow_definitions', ['id' => $workflow->id, 'status' => 'approved']);
    }

    public function test_an_approved_workflow_is_retired(): void
    {
        $workflow = $this->approvedWorkflow();

        $this->as($this->owner)
            ->postJson("/api/v1/intelligence/assisted-workflows/{$workflow->id}/retire", ['version' => $workflow->version])
            ->assertOk()
            ->assertJsonPath('status', 'retired');
    }

    public function test_a_workflow_may_not_be_approved_twice(): void
    {
        $workflow = $this->approvedWorkflow();

        $this->as($this->owner)
            ->postJson("/api/v1/intelligence/assisted-workflows/{$workflow->id}/approve", ['version' => $workflow->version])
            ->assertStatus(409);
    }

    public function test_a_member_may_not_approve_a_workflow(): void
    {
        $workflow = $this->workflow();

        $this->as($this->member)
            ->postJson("/api/v1/intelligence/assisted-workflows/{$workflow->id}/approve", ['version' => $workflow->version])
            ->assertForbidden();
    }

    public function test_approving_a_workflow_leaves_an_audit_record(): void
    {
        $workflow = $this->workflow();

        $this->as($this->owner)
            ->postJson("/api/v1/intelligence/assisted-workflows/{$workflow->id}/approve", ['version' => $workflow->version])
            ->assertOk();

        $this->assertDatabaseHas('audit_events', [
            'action' => 'ai.workflow.approve',
            'target_type' => 'ai_workflow_definition',
            'target_id' => $workflow->id,
        ]);
    }

    // Knowledge access.

    public function test_a_knowledge_source_is_approved(): void
    {
        $source = $this->knowledgeSource();

        $this->as($this->owner)
            ->postJson("/api/v1/intelligence/knowledge-access/{$source->id}/approve", ['version' => $source->version])
            ->assertOk()
            ->assertJsonPath('status', 'approved');

        $this->assertDatabaseHas('knowledge_sources', ['id' => $source->id, 'status' => 'approved']);
    }

    public function test_an_approved_knowledge_source_is_retired(): void
    {
        $source = $this->approvedKnowledgeSource();

        $this->as($this->owner)
            ->postJson("/api/v1/intelligence/knowledge-access/{$source->id}/retire", ['version' => $source->version])
            ->assertOk()
            ->assertJsonPath('status', 'retired');
    }

    public function test_a_knowledge_source_may_not_be_approved_twice(): void
    {
        $source = $this->approvedKnowledgeSource();

        $this->as($this->owner)
            ->postJson("/api/v1/intelligence/knowledge-access/{$source->id}/approve", ['version' => $source->version])
            ->assertStatus(409);
    }

    public function test_a_member_may_not_approve_a_knowledge_source(): void
    {
        $source = $this->knowledgeSource();

        $this->as($this->member)
            ->postJson("/api/v1/intelligence/knowledge-access/{$source->id}/approve", ['version' => $source->version])
            ->assertForbidden();
    }

    public function test_approving_a_knowledge_source_leaves_an_audit_record(): void
    {
        $source = $this->knowledgeSource();

        $this->as($this->owner)
            ->postJson("/api/v1/intelligence/knowledge-access/{$source->id}/approve", ['version' => $source->version])
            ->assertOk();

        $this->assertDatabaseHas('audit_events', [
            'action' => 'ai.knowledge.approve',
            'target_type' => 'knowledge_source',
            'target_id' => $source->id,
        ]);
    }

    // Shared rules.

    public function test_a_stale_version_is_refused(): void
    {
        $task = $this->task();

        $this->as($this->member)
            ->postJson("/api/v1/intelligence/assisted-tasks/{$task->id}/accept", ['version' => $task->version + 5])
            ->assertStatus(409);
    }

    public function test_a_change_needs_the_version(): void
    {
        $task = $this->task();

        $this->as($this->member)
            ->postJson("/api/v1/intelligence/assisted-tasks/{$task->id}/accept", [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['version']);
    }

    public function test_an_account_with_no_role_may_not_archive_a_conversation(): void
    {
        $conversation = $this->conversation();

        $this->as($this->outsider)
            ->postJson("/api/v1/intelligence/conversations/{$conversation->id}/archive", ['version' => $conversation->version])
            ->assertNotFound();
    }

    private function conversation(): AiConversation
    {
        return AiConversation::query()->create([
            'owner_id' => $this->owner->id,
            'workspace_id' => $this->workspace,
            'title' => 'About the waiting time',
            'expires_at' => now()->addHour(),
            'status' => 'active',
        ]);
    }

    private function archivedConversation(): AiConversation
    {
        $conversation = $this->conversation();
        $conversation->step($conversation->version, AiConversationStatus::Archived);

        return $conversation->refresh();
    }

    private function task(): AiTask
    {
        return AiTask::query()->create([
            'ai_request_id' => $this->aiRequestId(),
            'workspace_id' => $this->workspace,
            'assigned_to' => $this->member->id,
            'title' => 'Call the patient back',
            'status' => 'proposed',
        ]);
    }

    private function acceptedTask(): AiTask
    {
        $task = $this->task();
        $task->step($task->version, AiTaskStatus::Accepted);

        return $task->refresh();
    }

    private function workflow(): AiWorkflowDefinition
    {
        return AiWorkflowDefinition::query()->create([
            'workspace_id' => $this->workspace,
            'workflow_key' => 'appointment-reminder',
            'release' => '1.0',
            'definition' => ['steps' => ['look-up', 'remind']],
            'status' => 'draft',
        ]);
    }

    private function approvedWorkflow(): AiWorkflowDefinition
    {
        $workflow = $this->workflow();
        // An approved workflow records who approved it, as the controller does.
        $workflow->step($workflow->version, AiWorkflowStatus::Approved, fn (): array => [
            'approved_by' => $this->owner->id,
        ]);

        return $workflow->refresh();
    }

    private function knowledgeSource(): KnowledgeSource
    {
        return KnowledgeSource::query()->create([
            'workspace_id' => $this->workspace,
            'document_id' => $this->documentId(),
            'title' => 'The waiting times policy',
            'release' => '1.0',
            'status' => 'draft',
        ]);
    }

    private function approvedKnowledgeSource(): KnowledgeSource
    {
        $source = $this->knowledgeSource();
        // An approved source records who reviewed it, as the controller does.
        $source->step($source->version, KnowledgeSourceStatus::Approved, fn (): array => [
            'reviewed_by' => $this->owner->id,
            'reviewed_at' => now(),
        ]);

        return $source->refresh();
    }

    /** An AI request a task may come from. */
    private function aiRequestId(): string
    {
        $id = (string) Str::uuid();
        $document = $this->documentId();

        DB::table('ai_requests')->insert([
            'id' => $id,
            'requester_id' => $this->owner->id,
            'patient_id' => $this->patientId(),
            'document_id' => $document,
            'document_version' => 1,
            'task_type' => 'assistant',
            'mode' => 'interactive',
            'status' => 'finished',
            'model_key' => 'test-model',
            'correlation_id' => (string) Str::uuid(),
            'finished_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $id;
    }

    /** A document a knowledge source may come from. */
    private function documentId(): string
    {
        $id = (string) Str::uuid();

        DB::table('private_object_writes')->insert([
            'id' => $id,
            'disk' => 'local',
            'object_key' => "documents/{$id}.txt",
            'sha256' => hash('sha256', 'The waiting times policy'),
            'size' => 24,
            'mime' => 'text/plain',
            'finalized_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('documents')->insert([
            'id' => $id,
            'patient_id' => $this->patientId(),
            'uploaded_by' => $this->owner->id,
            'title' => 'The waiting times policy',
            'document_type' => 'other',
            'storage_disk' => 'local',
            'storage_key' => "documents/{$id}.txt",
            'content_type' => 'text/plain',
            'size_bytes' => 24,
            'sha256' => hash('sha256', 'The waiting times policy'),
            'scan_status' => 'clean',
            'status' => 'active',
            'version' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $id;
    }

    /** A patient the fixtures may hang from. */
    private function patientId(): string
    {
        if ($this->patient !== null) {
            return $this->patient;
        }

        $this->patient = (string) Str::uuid();
        DB::table('patients')->insert([
            'id' => $this->patient,
            'user_id' => $this->owner->id,
            'display_name' => 'Olive Owner',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $this->patient;
    }
}
