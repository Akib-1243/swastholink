<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Pages\Policies;

use App\Modules\ContentManagement\Pages\Models\ContentPage;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a content page.
 *
 * Platform staff with `catalog.manage` keep these records; they belong to no workspace.
 *
 * @extends RecordPolicy<ContentPage>
 */
final class ContentPagePolicy extends RecordPolicy
{
    protected const string ACCESS = 'platform';

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = [];
}
