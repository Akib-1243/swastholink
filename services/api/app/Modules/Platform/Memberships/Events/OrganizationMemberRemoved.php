<?php

declare(strict_types=1);

namespace App\Modules\Platform\Memberships\Events;

use App\Modules\Platform\Memberships\Models\Membership;
use Illuminate\Foundation\Events\Dispatchable;

/** A membership ended. The actor is the person who did it, who may be the member. */
final readonly class OrganizationMemberRemoved
{
    use Dispatchable;

    public function __construct(public Membership $membership, public string $actorId) {}
}
