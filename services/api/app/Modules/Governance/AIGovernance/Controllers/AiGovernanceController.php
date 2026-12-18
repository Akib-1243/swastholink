<?php

declare(strict_types=1);

namespace App\Modules\Governance\AIGovernance\Controllers;

use App\Modules\Governance\AIGovernance\Policies\AiGovernanceReviewPolicy;
use App\Modules\Intelligence\AISettings\Services\AiSettingState;
use App\Modules\Intelligence\AssistedWorkflows\Services\SyntheticRunner;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

final class AiGovernanceController
{
    public function __construct(private AuditService $audit, private AiGovernanceReviewPolicy $policy, private AiSettingState $state) {}

    public function authorize(Request $request): void
    {
        $this->policy->authorize($request);
    }

    public function reviews(Request $request): JsonResponse
    {
        $this->authorize($request);
        $task = $request->validate(['task_type' => ['required', Rule::in(AiGovernanceReviewPolicy::TASKS)]])['task_type'];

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
        $input = $request->validate(['task_type' => ['required', Rule::in(AiGovernanceReviewPolicy::TASKS)], 'decision' => 'required|in:approved,rejected,suspended', 'revision' => 'required|integer|min:0', 'reviewer_id' => 'prohibited', 'model_key' => 'sometimes|string|max:100']);

        return DB::transaction(function () use ($request, $input) {
            $task = $input['task_type'];
            $model = SyntheticRunner::modelFor($task);
            if ($input['decision'] === 'approved' && (str_ends_with($model, ':free') || isset($input['model_key']))) {
                abort_unless(($input['model_key'] ?? null) === $model, 409);
            }
            $this->state->lockGovernance();
            $rev = (int) DB::table('ai_governance_reviews')->where('task_type', $task)->max('revision');
            abort_unless($rev === (int) $input['revision'], 409);
            $id = (string) Str::uuid();
            DB::table('ai_governance_reviews')->insert(['id' => $id, 'task_type' => $task, 'model_key' => SyntheticRunner::modelFor($task), 'policy_version' => 'local-v1', 'reviewer_id' => $request->user()->id, 'reviewed_at' => now(), 'decision' => $input['decision'], 'revision' => $rev + 1]);
            $this->state->disableAfterReview($task, $model);
            $this->audit->record($request, 'ai.governance.review', 'ai_governance_review', $id);

            return $this->review($request, $id)->setStatusCode(201);
        });
    }
}
