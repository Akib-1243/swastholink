<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Promotions\Policies;

use App\Modules\HealthcareAccess\Promotions\Models\Promotion;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a promotion.
 *
 * Managers of the workspace change these records; readers may read them.
 *
 * @extends RecordPolicy<Promotion>
 */
final class PromotionPolicy extends RecordPolicy
{

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = [];
}
