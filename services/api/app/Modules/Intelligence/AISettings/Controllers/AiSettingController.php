<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AISettings\Controllers;

use App\Modules\Governance\AIGovernance\Policies\AiGovernanceReviewPolicy;
use App\Modules\Intelligence\AISettings\Services\AiSettingState;
use App\Modules\Intelligence\AssistedWorkflows\Services\SyntheticRunner;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

final class AiSettingController
{
    public function __construct(private AuditService $audit, private AiGovernanceReviewPolicy $policy, private AiSettingState $state) {}

    public function settings(Request $request): JsonResponse
    {
        $this->policy->authorize($request);

        $settings = DB::table('ai_settings')->orderBy('task_type')->get();
        foreach ($settings as $setting) {
            $setting->configured_model = SyntheticRunner::modelFor($setting->task_type);
        }

        return response()->json($settings);
    }

    public function setting(Request $request, string $id): JsonResponse
    {
        $this->policy->authorize($request);

        return response()->json(DB::table('ai_settings')->where('id', $id)->firstOrFail());
    }

    public function create(Request $request): JsonResponse
    {
        $this->policy->authorize($request);
        $task = $request->validate(['task_type' => ['required', Rule::in(AiGovernanceReviewPolicy::TASKS)], 'enabled' => 'prohibited'])['task_type'];

        return DB::transaction(function () use ($request, $task) {
            $this->state->lockGovernance();
            abort_if(DB::table('ai_settings')->where('task_type', $task)->exists(), 409);
            $id = (string) Str::uuid();
            DB::table('ai_settings')->insert(['id' => $id, 'task_type' => $task, 'model_key' => SyntheticRunner::modelFor($task), 'policy_version' => 'local-v1']);
            $this->audit->record($request, 'ai.settings.change', 'ai_setting', $id);

            return $this->setting($request, $id)->setStatusCode(201);
        });
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $this->policy->authorize($request);
        $input = $request->validate(['version' => 'required|integer|min:1', 'enabled' => 'required|boolean', 'approved_review_id' => 'nullable|uuid']);

        return DB::transaction(function () use ($request, $id, $input) {
            $this->state->lockGovernance();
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
