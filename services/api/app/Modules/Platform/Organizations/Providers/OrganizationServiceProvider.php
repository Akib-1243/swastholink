<?php

declare(strict_types=1);

namespace App\Modules\Platform\Organizations\Providers;

use App\Modules\Platform\Memberships\Events\OrganizationMemberAdded;
use App\Modules\Platform\Memberships\Events\OrganizationMemberRemoved;
use App\Modules\Platform\Memberships\Events\OrganizationMembershipSuspended;
use App\Modules\Platform\Memberships\Listeners\NotifyOrganizationMembershipChanged;
use App\Modules\Platform\Organizations\Contracts\OrganizationReader;
use App\Modules\Platform\Organizations\Events\OrganizationCreated;
use App\Modules\Platform\Organizations\Events\OrganizationOwnershipTransferred;
use App\Modules\Platform\Organizations\Listeners\InvalidateOrganizationAccessCache;
use App\Modules\Platform\Organizations\Services\OrganizationContextService;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

/** Organizations and their members; Memberships has no provider of its own. */
class OrganizationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(OrganizationReader::class, OrganizationContextService::class);
    }

    public function boot(): void
    {
        Event::listen([OrganizationCreated::class, OrganizationOwnershipTransferred::class], InvalidateOrganizationAccessCache::class);
        Event::listen([OrganizationMemberAdded::class, OrganizationMemberRemoved::class, OrganizationMembershipSuspended::class],
            NotifyOrganizationMembershipChanged::class);
    }
}
