<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Announcements\Policies;

use App\Modules\ContentManagement\Announcements\Models\Announcement;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a announcement.
 *
 * Managers of the workspace change these records; readers may read them.
 *
 * @extends RecordPolicy<Announcement>
 */
final class AnnouncementPolicy extends RecordPolicy
{

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = [];
}
