<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Actions;

use App\Modules\Intelligence\Assistance\Models\IntelligenceFeedback;
use App\Modules\Intelligence\Assistance\Models\IntelligenceRequest;
use App\Modules\Intelligence\Assistance\Models\IntelligenceResult;
use App\Modules\Intelligence\Assistance\Policies\IntelligenceFeedbackPolicy;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Records or replaces one person's feedback about an AI output. */
final class RecordAiFeedback
{
    public function __construct(private IntelligenceFeedbackPolicy $policy, private AuditService $audit) {}

    /**
     * @param  array{output_id: string, helpful: bool, reason_code?: string|null, comment?: string|null}  $input
     */
    public function handle(Request $request, array $input): IntelligenceFeedback
    {
        /** @var User $actor */
        $actor = $request->user();
        abort_unless($this->policy->record($actor), 403);

        return DB::transaction(function () use ($request, $actor, $input): IntelligenceFeedback {
            /** @var IntelligenceResult $result */
            $result = IntelligenceResult::query()->findOrFail($input['output_id']);
            $requesterId = IntelligenceRequest::query()->whereKey($result->ai_request_id)->value('requester_id');
            abort_unless($this->policy->view($actor, (string) $requesterId), 403);
            $feedback = IntelligenceFeedback::query()->where('output_id', $result->id)->where('user_id', $actor->id)->lockForUpdate()->first();
            if ($feedback === null) {
                /** @var IntelligenceFeedback $feedback */
                $feedback = IntelligenceFeedback::query()->create([
                    'output_id' => $result->id,
                    'user_id' => $actor->id,
                    'helpful' => (bool) $input['helpful'],
                    'reason_code' => $input['reason_code'] ?? null,
                    'comment' => $input['comment'] ?? null,
                ]);
            } else {
                $feedback->helpful = (bool) $input['helpful'];
                $feedback->reason_code = $input['reason_code'] ?? null;
                $feedback->comment = $input['comment'] ?? null;
                $feedback->version = (int) $feedback->version + 1;
                $feedback->save();
            }
            $this->audit->record($request, 'ai.feedback.create', 'ai_feedback', $feedback->id);

            return $feedback;
        });
    }
}
