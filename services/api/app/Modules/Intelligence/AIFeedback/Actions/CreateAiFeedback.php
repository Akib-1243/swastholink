<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AIFeedback\Actions;

use App\Modules\Intelligence\AIFeedback\Models\AiFeedback;
use App\Modules\Intelligence\AIFeedback\Policies\AiFeedbackPolicy;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Records or replaces one person's feedback about an AI output they requested. */
final class CreateAiFeedback
{
    public function __construct(private AiFeedbackPolicy $policy, private AuditService $audit) {}

    /**
     * @param  array{output_id: string, helpful: bool, reason_code?: string|null, comment?: string|null}  $input
     */
    public function handle(Request $request, array $input): AiFeedback
    {
        /** @var User $actor */
        $actor = $request->user();
        abort_unless($this->policy->record($actor), 403);
        $requester = DB::table('ai_outputs')
            ->join('ai_requests', 'ai_requests.id', '=', 'ai_outputs.ai_request_id')
            ->where('ai_outputs.id', $input['output_id'])
            ->value('ai_requests.requester_id');
        abort_if($requester === null, 404);
        abort_unless($requester === $actor->id || $this->policy->readsAll($actor), 403);

        return DB::transaction(function () use ($request, $actor, $input): AiFeedback {
            $feedback = AiFeedback::query()->where('output_id', $input['output_id'])->where('user_id', $actor->id)->lockForUpdate()->first();
            if ($feedback === null) {
                /** @var AiFeedback $feedback */
                $feedback = AiFeedback::query()->create([
                    'output_id' => $input['output_id'],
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
