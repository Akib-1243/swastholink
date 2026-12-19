<?php

declare(strict_types=1);

namespace App\Modules\Governance\Assurance\Policies;

use App\Modules\Governance\Assurance\Models\AssuranceReview;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a assurance review.
 *
 * Managers of the workspace change these records; readers may read them.
 *
 * @extends RecordPolicy<AssuranceReview>
 */
final class AssuranceReviewPolicy extends RecordPolicy
{

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = [];
}
