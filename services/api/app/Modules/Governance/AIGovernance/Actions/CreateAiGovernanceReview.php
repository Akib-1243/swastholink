<?php

declare(strict_types=1);

namespace App\Modules\Governance\AIGovernance\Actions;

use App\Modules\Governance\AIGovernance\Models\AiGovernanceReview;
use App\Modules\Governance\AIGovernance\Queries\AiGovernanceReviewQuery;
use App\Modules\Intelligence\AISettings\Services\AiSettingState;
use App\Modules\Intelligence\AssistedWorkflows\Services\SyntheticRunner;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Records one governance decision and disables the task until it is approved again. */
final class CreateAiGovernanceReview
{
    public function __construct(
        private AiGovernanceReviewQuery $reviews,
        private AiSettingState $state,
        private AuditService $audit,
    ) {}

    /**
     * @param  array{task_type: string, decision: string, revision: int, model_key?: string|null, comment?: string|null}  $input
     */
    public function handle(Request $request, array $input): AiGovernanceReview
    {
        return DB::transaction(function () use ($request, $input): AiGovernanceReview {
            $task = $input['task_type'];
            $model = SyntheticRunner::modelFor($task);
            if ($input['decision'] === 'approved' && (str_ends_with($model, ':free') || isset($input['model_key']))) {
                abort_unless(($input['model_key'] ?? null) === $model, 409);
            }
            $this->state->lockGovernance();
            $revision = $this->reviews->currentRevision($task);
            abort_unless($revision === (int) $input['revision'], 409);
            /** @var AiGovernanceReview $review */
            $review = AiGovernanceReview::query()->create([
                'task_type' => $task,
                'model_key' => $model,
                'policy_version' => 'local-v1',
                'reviewer_id' => $request->user()->id,
                'reviewed_at' => now(),
                'decision' => $input['decision'],
                'revision' => $revision + 1,
                'comment' => $input['comment'] ?? null,
            ]);
            $this->state->disableAfterReview($task, $model);
            $this->audit->record($request, 'ai.governance.review', 'ai_governance_review', $review->id);

            return $review;
        });
    }
}
