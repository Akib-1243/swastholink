<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Reviews\Controllers;

use App\Modules\HealthcareAccess\Reviews\Actions\CreateReview;
use App\Modules\HealthcareAccess\Reviews\Actions\DecideReviewReport;
use App\Modules\HealthcareAccess\Reviews\Actions\ReportReview;
use App\Modules\HealthcareAccess\Reviews\Enums\ReviewReportStatus;
use App\Modules\HealthcareAccess\Reviews\Models\ReviewReport;
use App\Modules\HealthcareAccess\Reviews\Queries\ReviewQuery;
use App\Modules\HealthcareAccess\Reviews\Requests\DecideReviewReportRequest;
use App\Modules\HealthcareAccess\Reviews\Requests\ReportReviewRequest;
use App\Modules\HealthcareAccess\Reviews\Requests\StoreReviewRequest;
use App\Modules\HealthcareAccess\Reviews\Resources\ReviewResource;
use App\Modules\Platform\Audit\Enums\AuditAction;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The reviews the signed-in account may read, and the reports about them. */
final class ReviewController
{
    public function __construct(private ReviewQuery $reviews, private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate(['moderationStatus' => ['sometimes', 'nullable', 'in:pending,published,rejected']]);
        $page = $this->reviews->paginate($request->user(), Page::size($request), $filters['moderationStatus'] ?? null);

        return Page::response($request, $page, ReviewResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $review = $this->reviews->find($request->user(), $id);

        return response()->json((new ReviewResource($review))->resolve($request));
    }

    /** The report is upheld, so the review it is about is taken down. */
    public function uphold(DecideReviewReportRequest $request, string $reportId, DecideReviewReport $decide): JsonResponse
    {
        return $this->decide($request, $reportId, $decide, ReviewReportStatus::Upheld);
    }

    /** The report is dismissed, so the review stands. */
    public function dismiss(DecideReviewReportRequest $request, string $reportId, DecideReviewReport $decide): JsonResponse
    {
        return $this->decide($request, $reportId, $decide, ReviewReportStatus::Dismissed);
    }

    /** The patient reviews a completed visit. It waits for moderation. */
    public function store(StoreReviewRequest $request, CreateReview $create): JsonResponse
    {
        $review = $create->handle($request->validated(), $request->user());
        $this->audit->record($request, 'review.create', 'review', $review->id);

        return response()->json((new ReviewResource($review))->resolve($request), 201);
    }

    /** Anyone signed in reports a published review for the provider or the platform to decide. */
    public function report(ReportReviewRequest $request, ReportReview $report, string $id): JsonResponse
    {
        $record = $report->handle($request->user(), $id, $request->validated('reasonCode'), $request->validated('details'));
        $this->audit->record($request, 'review_report.create', 'review_report', $record->id);

        return response()->json([
            'id' => $record->id,
            'reviewId' => $record->review_id,
            'reasonCode' => $record->reason_code,
            'status' => $record->status,
            'version' => $record->version,
        ], 201);
    }

    private function decide(DecideReviewReportRequest $request, string $reportId, DecideReviewReport $decide, ReviewReportStatus $status): JsonResponse
    {
        $report = $decide->handle($request, ReviewReport::query()->with('review')->findOrFail($reportId), $status);

        $this->audit->record($request,
            match ($status) {
                ReviewReportStatus::Upheld => AuditAction::ReviewReportUpheld->value,
                ReviewReportStatus::Dismissed => AuditAction::ReviewReportDismissed->value,
                default => throw new \LogicException('Unexpected review report status: '.$status->value),
            },
            'review_report', $report->id);

        // The record the caller asked about is the review the report was about.
        return response()->json((new ReviewResource($report->review->refresh()))->resolve($request));
    }
}
