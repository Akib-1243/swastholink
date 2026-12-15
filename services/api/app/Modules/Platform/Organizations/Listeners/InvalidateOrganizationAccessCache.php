<?php

declare(strict_types=1);

namespace App\Modules\Platform\Organizations\Listeners;

use App\Modules\Platform\Organizations\Events\OrganizationCreated;
use App\Modules\Platform\Organizations\Events\OrganizationOwnershipTransferred;

/** Access is always read from the database, except what this request already loaded for its user. */
final class InvalidateOrganizationAccessCache
{
    public function handle(OrganizationCreated|OrganizationOwnershipTransferred $event): void
    {
        request()->user()?->unsetRelations();
    }
}
