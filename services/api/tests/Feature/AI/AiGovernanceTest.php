<?php

namespace Tests\Feature\AI;

use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Workspaces\Models\Workspace;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

final class AiGovernanceTest extends TestCase
{
    use RefreshDatabase;

    private const G = '/api/v1/governance/ai-governance';

    private const S = '/api/v1/intelligence/ai-settings';

    public function test_only_admin_with_capability_can_manage_local_reviews(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->getJson(self::S)->assertForbidden();
        $user->roles()->attach(Role::where('code', 'platform_reviewer')->firstOrFail());
        $this->postJson(self::G)->assertForbidden();
        $admin = Role::where('code', 'platform_admin')->firstOrFail();
        $user->roles()->attach($admin);
        $this->getJson(self::S)->assertOk();
        $admin->capabilities()->detach($admin->capabilities()->where('code', 'ai.manage')->firstOrFail());
        $this->getJson(self::S)->assertForbidden();
    }

    public function test_synthetic_workflow_needs_current_approval(): void
    {
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('code', 'platform_admin')->firstOrFail());
        $this->actingAs($user);
        config(['intelligence.enabled' => true, 'intelligence.url' => 'http://127.0.0.1:8001', 'intelligence.token' => str_repeat('s', 40)]);
        $path = '/api/v1/intelligence/assisted-workflows';
        $payload = ['task' => 'assistant', 'fixture' => 'complete'];
        $this->postJson($path, $payload)->assertForbidden();
        $task = ['task_type' => 'assistant'];
        $review = $this->postJson(self::G, $task + ['revision' => 0, 'decision' => 'approved'])->assertCreated()->json('id');
        $id = $this->postJson(self::S, $task)->assertCreated()->json('id');
        $this->patchJson(self::S.'/'.$id, ['enabled' => true, 'version' => 1, 'approved_review_id' => $review])->assertOk();
        $this->postJson($path, $payload + ['prompt' => 'ignored'])->assertUnprocessable();
        Http::preventStrayRequests();
        Http::fake(['http://127.0.0.1:8001/v1/assistant/messages' => function ($request) {
            $id = $request->header('X-Request-ID')[0];

            return Http::response(['request_id' => $id, 'mode' => 'synthetic', 'model' => 'synthetic-v1', 'review_required' => true, 'output' => 'A12', 'source_refs' => ['synthetic:report#L1'], 'status' => 'supported', 'task' => 'assistant'], 200, ['X-Request-ID' => $id]);
        }]);
        $run = $this->postJson($path, $payload)->assertCreated()->assertJsonPath('output', 'A12')->json('id');
        $this->getJson($path)->assertJsonCount(1);
        $this->getJson($path.'/'.$run)->assertOk();
        $this->postJson(self::G, $task + ['revision' => 1, 'decision' => 'suspended'])->assertCreated();
        $this->getJson($path.'/'.$run)->assertNotFound();
    }

    private function enableAssistant(): void
    {
        $admin = User::factory()->create();
        $admin->roles()->attach(Role::where('code', 'platform_admin')->firstOrFail());
        $this->actingAs($admin);
        config(['intelligence.enabled' => true, 'intelligence.url' => 'http://127.0.0.1:8001', 'intelligence.token' => str_repeat('s', 40)]);
        foreach (['assistant', 'knowledge', 'summarization', 'clinical_intelligence', 'workflows'] as $key) {
            $task = ['task_type' => $key];
            $review = $this->postJson(self::G, $task + ['revision' => 0, 'decision' => 'approved'])->assertCreated()->json('id');
            $id = $this->postJson(self::S, $task)->assertCreated()->json('id');
            $this->patchJson(self::S.'/'.$id, ['enabled' => true, 'version' => 1, 'approved_review_id' => $review])->assertOk();
        }
        Http::preventStrayRequests();
        Http::fake(['http://127.0.0.1:8001/v1/*' => function ($request) {
            $id = $request->header('X-Request-ID')[0];
            $task = match (basename($request->url())) {
                'messages' => 'assistant','explain-report' => 'explain_report','summarize' => 'summarization','search' => 'knowledge','clinical-summary' => 'clinical_intelligence','runs' => 'workflows'
            };

            return Http::response(['request_id' => $id, 'mode' => 'synthetic', 'model' => 'synthetic-v1', 'review_required' => true, 'output' => 'A12', 'source_refs' => [$task === 'knowledge' ? 'synthetic:glossary#L1' : 'synthetic:report#L1'], 'status' => 'supported', 'execution_id' => $task === 'workflows' ? (string) Str::uuid() : null, 'task' => $task], 200, ['X-Request-ID' => $id]);
        }]);
    }

    public function test_assistant_history_and_feedback_are_private_and_expire(): void
    {
        $this->enableAssistant();
        $user = User::factory()->create();
        $this->actingAs($user);
        $base = '/api/v1/intelligence/';
        $path = $base.'conversations';
        $payload = ['fixture' => 'complete'];
        $this->postJson($path, $payload)->assertForbidden();
        $user->patient()->create(['display_name' => 'Fictional']);
        $this->postJson($path, $payload + ['prompt' => 'extra'])->assertUnprocessable();
        Http::assertNothingSent();
        $id = $this->postJson($path, $payload)->assertCreated()->json('id');
        foreach (['messages', 'explain-report', 'summarize-records'] as $op) {
            $this->postJson('/api/v1/assistance/'.$op, $payload + ['conversation_id' => $id])->assertCreated();
        }
        $this->getJson($path)->assertJsonCount(4);
        $this->getJson($path.'/'.$id)->assertJsonPath('output', 'A12');
        $knowledge = $this->postJson($base.'knowledge-access', $payload)->assertCreated()->json('id');
        $this->getJson($base.'knowledge-access/'.$knowledge)->assertOk();
        $this->getJson($base.'knowledge-access')->assertJsonCount(1);
        $this->getJson($base.'ai-usage')->assertJsonCount(5);
        $this->getJson($base.'ai-usage/'.$id)->assertOk()->assertJsonMissingPath('output');
        $feedback = ['id' => $id, 'feedback' => 'helpful'];
        $this->postJson($base.'ai-feedback', $feedback)->assertCreated();
        $this->postJson($base.'ai-feedback', $feedback)->assertConflict();
        $this->getJson($base.'ai-feedback')->assertJsonCount(1);
        $this->getJson($base.'ai-feedback/'.$id)->assertJsonPath('feedback', 'helpful');
        $other = User::factory()->create();
        $other->patient()->create(['display_name' => 'Other fictional']);
        $this->actingAs($other)->getJson($path.'/'.$id)->assertNotFound();
        $this->postJson($base.'ai-feedback', $feedback)->assertNotFound();
        $this->getJson($base.'ai-usage')->assertJsonCount(0);
        $this->postJson('/api/v1/assistance/messages', $payload + ['conversation_id' => $id])->assertNotFound();
        $this->travel(11)->minutes();
        $this->actingAs($user)->getJson($path.'/'.$id)->assertNotFound();
    }

    public function test_clinician_requires_current_credentials_and_workspace(): void
    {
        $this->enableAssistant();
        $user = User::factory()->create();
        $workspace = Workspace::create(['owner_user_id' => $user->id, 'name' => 'Fictional', 'status' => 'active']);
        $input = ['workspace_id' => $workspace->id, 'fixture' => 'complete'];
        $path = '/api/v1/intelligence/conversations';
        $professional = $user->professional()->create(['profession_code' => 'physician', 'public_name' => 'Synthetic', 'slug' => 'synthetic']);
        $credential = $professional->credentials()->create(['issuer' => 'Synthetic', 'identifier' => 'TEST-01', 'credential_type' => 'medical_license', 'status' => 'verified']);
        $this->actingAs($user)->postJson($path, $input)->assertForbidden();
        $membership = $user->memberships()->create(['workspace_id' => $workspace->id, 'status' => 'active', 'joined_at' => now()]);
        $membership->roles()->attach(Role::where('code', 'clinician')->firstOrFail());
        $id = $this->postJson($path, $input)->assertCreated()->json('id');
        $url = $path.'/'.$id.'?workspace_id='.$workspace->id;
        $this->getJson($url)->assertOk();
        $user->patient()->create(['display_name' => 'Synthetic']);
        $this->getJson($path.'/'.$id)->assertNotFound();
        $support = '/api/v1/clinical/clinical-decision-support';
        $query = '?workspace_id='.$workspace->id;
        $this->getJson($support)->assertForbidden();
        foreach (['assisted-tasks', 'assisted-workflows'] as $endpoint) {
            $urlBase = '/api/v1/intelligence/'.$endpoint;
            $run = $this->postJson($urlBase, $input)->assertCreated()->json('id');
            $this->getJson($urlBase.$query)->assertJsonCount(1);
            $this->getJson($urlBase.'/'.$run.$query)->assertOk();
            if ($endpoint === 'assisted-tasks') {
                $this->getJson($support.$query)->assertJsonCount(1);
                $this->getJson($support.'/'.$run.$query)->assertJsonPath('task', 'clinical_intelligence');
            } else {
                $this->getJson($support.'/'.$run.$query)->assertNotFound();
            }
        }
        $credential->update(['expires_on' => now()->subDay()]);
        $this->getJson($url)->assertForbidden();
        $this->getJson($support.$query)->assertForbidden();
    }

    public function test_unexpected_model_vectors_and_execution_ids_are_rejected(): void
    {
        $admin = User::factory()->create();
        $admin->roles()->attach(Role::where('code', 'platform_admin')->firstOrFail());
        $this->actingAs($admin);
        config(['intelligence.enabled' => true, 'intelligence.url' => 'http://127.0.0.1:8001', 'intelligence.token' => str_repeat('s', 40)]);
        $task = ['task_type' => 'assistant'];
        $review = $this->postJson(self::G, $task + ['revision' => 0, 'decision' => 'approved'])->assertCreated()->json('id');
        $id = $this->postJson(self::S, $task)->assertCreated()->json('id');
        $this->patchJson(self::S.'/'.$id, ['enabled' => true, 'version' => 1, 'approved_review_id' => $review])->assertOk();
        Http::preventStrayRequests();
        $invalid = [['model' => 'unknown'], ['vector' => [1]], ['execution_id' => 'unexpected'], ['source_refs' => ['synthetic:queue']]];
        Http::fake(['http://127.0.0.1:8001/v1/assistant/messages' => function ($request) use (&$invalid) {
            $id = $request->header('X-Request-ID')[0];

            return Http::response(array_shift($invalid) + ['request_id' => $id, 'mode' => 'synthetic', 'model' => 'synthetic-v1', 'review_required' => true, 'output' => 'A12', 'source_refs' => ['synthetic:report#L1'], 'status' => 'supported', 'task' => 'assistant'], 200, ['X-Request-ID' => $id]);
        }]);
        for ($i = 0; $i < 4; $i++) {
            $this->postJson('/api/v1/intelligence/assisted-workflows', ['task' => 'assistant', 'fixture' => 'complete'])->assertStatus(502);
        }
        $this->assertDatabaseEmpty('ai_workflows');
    }

    public function test_external_source_checks_require_explicit_approval_of_the_configured_free_model(): void
    {
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('code', 'platform_admin')->firstOrFail());
        $this->actingAs($user);
        $task = ['task_type' => 'assistant'];
        $setting = $this->postJson(self::S, $task)->assertCreated()->json('id');
        Http::fake();
        $model = 'liquid/lfm-3-1.7b:free';
        config(['intelligence.verified_model' => $model]);
        $this->getJson(self::S)->assertJsonPath('0.configured_model', $model);
        $input = $task + ['decision' => 'approved', 'revision' => 0];
        $this->postJson(self::G, $input)->assertConflict();
        $this->postJson(self::G, $input + ['model_key' => 'synthetic-v1'])->assertConflict();
        $review = $this->postJson(self::G, $input + ['model_key' => $model])->assertCreated()->json('id');
        config(['intelligence.verified_model' => '']);
        $this->patchJson(self::S.'/'.$setting, ['version' => 2, 'enabled' => true, 'approved_review_id' => $review])->assertConflict();
        Http::assertNothingSent();
    }

    public function test_latest_approval_and_version_are_required(): void
    {
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('code', 'platform_admin')->firstOrFail());
        $this->actingAs($user);
        $task = ['task_type' => 'assistant'];
        $id = $this->postJson(self::S, $task)->assertCreated()->json('id');
        $path = self::S.'/'.$id;
        $this->patchJson($path, ['version' => 1, 'enabled' => true])->assertConflict();
        $review = $this->postJson(self::G, $task + ['revision' => 0, 'decision' => 'approved'])->assertCreated()->assertJsonPath('reviewer_id', $user->id)->json('id');
        $this->getJson(self::G.'/'.$review)->assertOk();
        $this->getJson(self::G.'?task_type=assistant')->assertJsonCount(1);
        $change = ['enabled' => true, 'approved_review_id' => $review];
        $this->patchJson($path, $change + ['version' => 2])->assertOk();
        $this->patchJson($path, $change + ['version' => 2])->assertConflict();
        $this->postJson(self::G, $task + ['revision' => 1, 'decision' => 'suspended'])->assertCreated();
        $this->assertFalse((bool) $this->getJson($path)->assertOk()->json('enabled'));
        $this->patchJson($path, $change + ['version' => 4])->assertConflict();
    }
}
