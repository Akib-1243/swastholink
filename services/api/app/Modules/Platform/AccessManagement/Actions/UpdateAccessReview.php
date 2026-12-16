<?php

declare(strict_types=1);

namespace App\Modules\Platform\AccessManagement\Actions;

use App\Modules\Platform\AccessManagement\Models\AccessReview;
use App\Modules\Platform\AccessManagement\Policies\AccessReviewPolicy;
use App\Modules\Platform\AccessManagement\Requests\UpdateAccessReviewRequest;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;

/** Call inside a transaction. */
final class UpdateAccessReview
{
    public function __construct(private AccessReviewPolicy $policy, private AuditService $audit) {}

    public function handle(UpdateAccessReviewRequest $request, AccessReview $review): void
    {
        /** @var User $actor */
        $actor = $request->user();
        abort_unless($this->policy->correct($actor, $review), 403, 'Only the reviewer can correct this review.');
        $review->changeAtVersion($request->integer('version'), $request->safe()->except('version'));
        $this->audit->record($request, 'access_review.update', 'access_review', $review->id, workspaceId: $review->workspace_id);
    }
}
