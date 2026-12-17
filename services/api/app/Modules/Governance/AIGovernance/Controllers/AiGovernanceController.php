<?php

declare(strict_types=1);

namespace App\Modules\Governance\AIGovernance\Controllers;

use App\Modules\Intelligence\AssistedWorkflows\Services\SyntheticRunner;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

final class AiGovernanceController
{
    private const TASKS = ['assistant', 'agents', 'clinical_intelligence', 'operational_intelligence', 'population_health', 'knowledge', 'retrieval', 'embeddings', 'documents', 'summarization', 'classification', 'recommendations', 'workflows', 'executions', 'safety', 'evaluation', 'extraction'];

    public function __construct(private AuditService $audit) {}

    public function authorize(Request $request): void
    {
        abort_unless(app()->environment(['local', 'testing']), 404);
        $user = $request->user();
        abort_unless($user->hasVerifiedEmail() && $user->roles()->where('scope', 'platform')->where('code', 'platform_admin')->whereHas('capabilities', fn ($q) => $q->where('code', 'ai.manage'))->exists(), 403);
    }

    private function lockGovernance(): void
    {
        DB::table('capabilities')->where('code', 'ai.manage')->lockForUpdate()->firstOrFail();
    }

    public function reviews(Request $request): JsonResponse
    {
        $this->authorize($request);
        $task = $request->validate(['task_type' => ['required', Rule::in(self::TASKS)]])['task_type'];

        return response()->json(DB::table('ai_governance_reviews')->where('task_type', $task)->orderByDesc('revision')->limit(50)->get());
    }

    public function review(Request $request, string $id): JsonResponse
    {
        $this->authorize($request);

        return response()->json(DB::table('ai_governance_reviews')->where('id', $id)->firstOrFail());
    }

    public function record(Request $request): JsonResponse
    {
        $this->authorize($request);
        $input = $request->validate(['task_type' => ['required', Rule::in(self::TASKS)], 'decision' => 'required|in:approved,rejected,suspended', 'revision' => 'required|integer|min:0', 'reviewer_id' => 'prohibited', 'model_key' => 'sometimes|string|max:100']);

        return DB::transaction(function () use ($request, $input) {
            $task = $input['task_type'];
            $model = SyntheticRunner::modelFor($task);
            if ($input['decision'] === 'approved' && (str_ends_with($model, ':free') || isset($input['model_key']))) {
                abort_unless(($input['model_key'] ?? null) === $model, 409);
            }
            $this->lockGovernance();
            $rev = (int) DB::table('ai_governance_reviews')->where('task_type', $task)->max('revision');
            abort_unless($rev === (int) $input['revision'], 409);
            $id = (string) Str::uuid();
            DB::table('ai_governance_reviews')->insert(['id' => $id, 'task_type' => $task, 'model_key' => SyntheticRunner::modelFor($task), 'policy_version' => 'local-v1', 'reviewer_id' => $request->user()->id, 'reviewed_at' => now(), 'decision' => $input['decision'], 'revision' => $rev + 1]);
            DB::table('ai_settings')->where('task_type', $task)->update(['model_key' => SyntheticRunner::modelFor($task), 'enabled' => false, 'approved_review_id' => null, 'version' => DB::raw('version + 1')]);
            $this->audit->record($request, 'ai.governance.review', 'ai_governance_review', $id);

            return $this->review($request, $id)->setStatusCode(201);
        });
    }

    public function settings(Request $request): JsonResponse
    {
        $this->authorize($request);

        $settings = DB::table('ai_settings')->orderBy('task_type')->get();
        foreach ($settings as $setting) {
            $setting->configured_model = SyntheticRunner::modelFor($setting->task_type);
        }

        return response()->json($settings);
    }

    public function setting(Request $request, string $id): JsonResponse
    {
        $this->authorize($request);

        return response()->json(DB::table('ai_settings')->where('id', $id)->firstOrFail());
    }

    public function create(Request $request): JsonResponse
    {
        $this->authorize($request);
        $task = $request->validate(['task_type' => ['required', Rule::in(self::TASKS)], 'enabled' => 'prohibited'])['task_type'];

        return DB::transaction(function () use ($request, $task) {
            $this->lockGovernance();
            abort_if(DB::table('ai_settings')->where('task_type', $task)->exists(), 409);
            $id = (string) Str::uuid();
            DB::table('ai_settings')->insert(['id' => $id, 'task_type' => $task, 'model_key' => SyntheticRunner::modelFor($task), 'policy_version' => 'local-v1']);
            $this->audit->record($request, 'ai.settings.change', 'ai_setting', $id);

            return $this->setting($request, $id)->setStatusCode(201);
        });
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $this->authorize($request);
        $input = $request->validate(['version' => 'required|integer|min:1', 'enabled' => 'required|boolean', 'approved_review_id' => 'nullable|uuid']);

        return DB::transaction(function () use ($request, $id, $input) {
            $this->lockGovernance();
            $s = DB::table('ai_settings')->where('id', $id)->lockForUpdate()->firstOrFail();
            abort_unless((int) $s->version === (int) $input['version'], 409);
            $approval = null;
            if ($input['enabled']) {
                $review = DB::table('ai_governance_reviews')->where('task_type', $s->task_type)->orderByDesc('revision')->first();
                abort_unless($review && $s->model_key === SyntheticRunner::modelFor($s->task_type) && $review->decision === 'approved' && $review->model_key === $s->model_key && $review->policy_version === $s->policy_version && $review->id === ($input['approved_review_id'] ?? null), 409);
                $approval = $review->id;
            }
            DB::table('ai_settings')->where('id', $id)->update(['enabled' => (bool) $input['enabled'], 'approved_review_id' => $approval, 'version' => $s->version + 1]);
            $this->audit->record($request, 'ai.settings.change', 'ai_setting', $id);

            return $this->setting($request, $id);
        });
    }
}
