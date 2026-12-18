<?php

declare(strict_types=1);

namespace App\Modules\Clinical\ClinicalDecisionSupport\Controllers;

use App\Modules\Clinical\ClinicalDecisionSupport\Enums\ClinicalDecisionReviewStatus;
use App\Modules\Clinical\ClinicalDecisionSupport\Models\ClinicalDecisionReview;
use App\Modules\Clinical\ClinicalDecisionSupport\Policies\ClinicalDecisionReviewPolicy;
use App\Modules\Clinical\ClinicalDecisionSupport\Queries\ClinicalDecisionReviewQuery;
use App\Modules\Clinical\ClinicalDecisionSupport\Requests\AcceptClinicalDecisionReviewRequest;
use App\Modules\Clinical\ClinicalDecisionSupport\Requests\RejectClinicalDecisionReviewRequest;
use App\Modules\Clinical\ClinicalDecisionSupport\Resources\ClinicalDecisionReviewResource;
use App\Modules\Intelligence\Assistance\Services\FictionalExamples;
use App\Modules\Platform\Audit\Enums\AuditAction;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Clinical decision reviews: the existing synthetic reads plus the owner-approved
 * state changes (SL-API-857, SL-API-858).
 */
final class ClinicalDecisionReviewController
{
    public function __construct(
        private ClinicalDecisionReviewQuery $reviews,
        private ClinicalDecisionReviewPolicy $policy,
        private AuditService $audit,
        private FictionalExamples $examples,
    ) {}

    /** The list read keeps the local synthetic contract. */
    public function index(Request $request): JsonResponse
    {
        return $this->examples->index($request, 'clinical_intelligence');
    }

    /** The single read keeps the local synthetic contract. */
    public function show(Request $request): JsonResponse
    {
        return $this->examples->show($request, 'clinical_intelligence');
    }

    public function accept(AcceptClinicalDecisionReviewRequest $request, string $id): JsonResponse
    {
        return $this->decide(
            $request,
            $id,
            ClinicalDecisionReviewStatus::Accepted,
            AuditAction::ClinicalDecisionReviewAccept->value,
            'You may not accept this clinical decision review.',
        );
    }

    public function reject(RejectClinicalDecisionReviewRequest $request, string $id): JsonResponse
    {
        return $this->decide(
            $request,
            $id,
            ClinicalDecisionReviewStatus::Rejected,
            AuditAction::ClinicalDecisionReviewReject->value,
            'You may not reject this clinical decision review.',
        );
    }

    private function decide(
        FormRequest $request,
        string $id,
        ClinicalDecisionReviewStatus $next,
        string $auditAction,
        string $deniedMessage,
    ): JsonResponse {
        $actor = $this->user($request);
        $review = $this->reviews->visibleTo($actor)->findOrFail($id);
        abort_unless($this->policy->decide($actor, $review), 403, $deniedMessage);

        $reason = $request->validated('decisionReason');

        $review->step($request->integer('version'), $next, fn (): array => [
            'reviewer_id' => $actor->id,
            'reviewed_at' => now(),
            'decision_reason' => is_string($reason) ? $reason : null,
        ]);

        $this->audit->record(
            $request,
            $auditAction,
            'clinical_decision_review',
            $review->id,
            workspaceId: $review->record->workspace_id,
        );

        return response()->json((new ClinicalDecisionReviewResource($review))->resolve($request));
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }
}
