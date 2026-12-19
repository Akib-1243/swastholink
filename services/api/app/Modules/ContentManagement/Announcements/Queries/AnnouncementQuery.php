<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Announcements\Queries;

use App\Modules\ContentManagement\Announcements\Models\Announcement;
use App\Modules\ContentManagement\Announcements\Policies\AnnouncementPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The announcement records a user may see.
 *
 * @extends RecordQuery<Announcement>
 */
final class AnnouncementQuery extends RecordQuery
{
    protected const array FILTERS = [
        'workspaceId' => 'workspace_id',
        'audience' => 'audience',
    ];

    protected const ?string SEARCH = 'title';

    public function __construct(AnnouncementPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return Announcement::class;
    }
}
