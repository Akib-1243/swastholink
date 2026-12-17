<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Reviews\Actions;

use App\Modules\HealthcareAccess\Reviews\Enums\ModerationStatus;
use App\Modules\HealthcareAccess\Reviews\Enums\ReviewReportStatus;
use App\Modules\HealthcareAccess\Reviews\Models\ReviewReport;
use App\Modules\HealthcareAccess\Reviews\Policies\ReviewPolicy;
use App\Modules\HealthcareAccess\Reviews\Requests\DecideReviewReportRequest;
use App\Modules\Platform\Identity\Models\User;

/**
 * Decide a report about a review.
 *
 * The report is decided once. Upholding it takes the review down; dismissing it
 * leaves the review as it was. A decided report is never reopened, because the
 * decision has been made and the reason recorded.
 *
 * Call inside a transaction.
 */
final class DecideReviewReport
{
    public function __construct(private ReviewPolicy $policy) {}

    /**
     * @param  ReviewReportStatus::Upheld|ReviewReportStatus::Dismissed  $status
     */
    public function handle(DecideReviewReportRequest $request, ReviewReport $report, ReviewReportStatus $status): ReviewReport
    {
        /** @var User $actor */
        $actor = $request->user();
        $review = $report->review;

        abort_if($review === null, 404, 'That review no longer exists.');
        abort_unless($this->policy->decide($actor, $review), 403, 'You may not decide this report.');

        abort_unless($report->state() === ReviewReportStatus::Open, 409, 'This report has already been decided.');

        $report->changeAtVersion($request->integer('version'), [
            'status' => $status->value,
            'decided_by' => $actor->id,
            'decided_at' => now(),
        ]);

        // An upheld report takes the review down; a dismissed one leaves it as it was.
        if ($status === ReviewReportStatus::Upheld) {
            $review->changeAtVersion($review->version, [
                'moderation_status' => ModerationStatus::Rejected->value,
                'moderated_by' => $actor->id,
            ]);
        }

        return $report;
    }
}
