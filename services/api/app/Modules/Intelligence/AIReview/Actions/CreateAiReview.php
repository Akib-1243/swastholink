<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AIReview\Actions;

use App\Modules\Intelligence\AIReview\Models\AiReview;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

/** Records a review decision about an output that is still waiting for review. */
final class CreateAiReview
{
    public function __construct(private AuditService $audit) {}

    /**
     * @param  array{output_id: string, version: int, decision: string, corrected_text?: string|null, comment?: string|null}  $input
     */
    public function handle(Request $request, array $input): AiReview
    {
        /** @var User $actor */
        $actor = $request->user();

        return DB::transaction(function () use ($request, $actor, $input): AiReview {
            $output = DB::table('ai_outputs')->where('id', $input['output_id'])->lockForUpdate()->first();
            abort_if($output === null, 404);
            $requester = DB::table('ai_requests')->where('id', $output->ai_request_id)->value('requester_id');
            abort_unless($requester === $actor->id, 404);
            abort_unless($output->review_status === 'waiting' && (int) $output->version === (int) $input['version'], 409);
            /** @var AiReview $review */
            $review = AiReview::query()->create([
                'output_id' => $output->id,
                'reviewer_id' => $actor->id,
                'decision' => $input['decision'],
                'reviewed_at' => now(),
                'comment' => $input['comment'] ?? null,
                'corrected_text_encrypted' => isset($input['corrected_text']) ? Crypt::encryptString($input['corrected_text']) : null,
            ]);
            DB::table('ai_outputs')->where('id', $output->id)->update([
                'review_status' => $input['decision'],
                'version' => (int) $output->version + 1,
            ]);
            $this->audit->record($request, 'document.extraction.review', 'ai_output', $output->id);

            return $review;
        });
    }
}
