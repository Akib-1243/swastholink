<?php

declare(strict_types=1);

namespace App\Modules\Platform\AccessManagement\Actions;

use App\Modules\Platform\AccessManagement\Models\AccessReview;
use App\Modules\Platform\AccessManagement\Policies\AccessReviewPolicy;
use App\Modules\Platform\AccessManagement\Requests\StoreAccessReviewRequest;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Models\Membership;

/** Records the result of a review. It does not change the member's access. Call inside a transaction. */
final class CreateAccessReview
{
    public function __construct(private AccessReviewPolicy $policy, private AuditService $audit) {}

    public function handle(StoreAccessReviewRequest $request): AccessReview
    {
        /** @var User $actor */
        $actor = $request->user();
        $membership = Membership::query()->whereIn('status', ['active', 'suspended'])->whereKey($request->validated('membershipId'))->first();
        // The same answer for an unknown member, so an id cannot be tested here.
        abort_unless($membership !== null && $this->policy->review($actor, $membership), 403,
            'You can review only other members of a workspace you manage.');

        $review = AccessReview::query()->create([
            'workspace_id' => $membership->workspace_id,
            'membership_id' => $membership->id,
            'reviewer_id' => $actor->id,
            'decision' => $request->validated('decision'),
            'comment' => $request->validated('comment'),
            'reviewed_at' => now(),
        ]);
        $this->audit->record($request, 'access_review.create', 'access_review', $review->id, workspaceId: $review->workspace_id);

        return $review;
    }
}
