<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Services;

use App\Modules\Intelligence\Assistance\Enums\ReviewStatus;
use App\Modules\Intelligence\Assistance\Events\IntelligenceResultReviewed;
use App\Modules\Intelligence\Assistance\Models\IntelligenceRequest;
use App\Modules\Intelligence\Assistance\Models\IntelligenceResult;
use App\Modules\Intelligence\Assistance\Models\IntelligenceReview;
use App\Modules\Intelligence\Assistance\Policies\IntelligenceResultPolicy;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

/** Records a person's review of one AI output. The output is never written to a clinical record here. */
final class IntelligenceReviewService
{
    public function __construct(private IntelligenceResultPolicy $policy, private AuditService $audit) {}

    /**
     * @param  array{output_id: string, version: int, decision: string, corrected_text?: string|null, comment?: string|null}  $input
     */
    public function decide(Request $request, array $input): IntelligenceResult
    {
        /** @var User $actor */
        $actor = $request->user();
        abort_unless($this->policy->record($actor), 403);

        return DB::transaction(function () use ($request, $actor, $input): IntelligenceResult {
            /** @var IntelligenceResult $result */
            $result = IntelligenceResult::query()->lockForUpdate()->findOrFail($input['output_id']);
            $requesterId = IntelligenceRequest::query()->whereKey($result->ai_request_id)->value('requester_id');
            abort_unless($this->policy->review($actor, (string) $requesterId), 404);
            abort_unless($result->review_status === ReviewStatus::Waiting->value && (int) $result->version === (int) $input['version'], 409);
            IntelligenceReview::query()->create([
                'output_id' => $result->id,
                'reviewer_id' => $actor->id,
                'decision' => $input['decision'],
                'reviewed_at' => now(),
                'comment' => $input['comment'] ?? null,
                'corrected_text_encrypted' => isset($input['corrected_text']) ? Crypt::encryptString($input['corrected_text']) : null,
            ]);
            $result->forceFill(['review_status' => $input['decision'], 'version' => (int) $result->version + 1])->save();
            $this->audit->record($request, 'ai.output.review', 'ai_output', $result->id);
            IntelligenceResultReviewed::dispatch($result->id, $input['decision'], $actor->id);

            return $result->refresh();
        });
    }

    /**
     * @return Collection<int, IntelligenceReview>
     */
    public function history(string $outputId): Collection
    {
        return IntelligenceReview::query()->where('output_id', $outputId)->orderByDesc('reviewed_at')->get();
    }
}
