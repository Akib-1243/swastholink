<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\WorkforceManagement\Policies;

use App\Modules\HealthcareOperations\WorkforceManagement\Models\WorkforceShift;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a workforce shift.
 *
 * The verified professionals and managers of the workspace act on these records; readers may read them. A row reaches its workspace through `membership_id memberships`.
 *
 * @extends RecordPolicy<WorkforceShift>
 */
final class WorkforceShiftPolicy extends RecordPolicy
{
    protected const string ACCESS = 'clinical';

    protected const array PATH = [['membership_id', 'memberships']];

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = ['membership_id' => 'memberships'];
}
