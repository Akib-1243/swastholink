<?php

declare(strict_types=1);

namespace App\Modules\Platform\Organizations\Events;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Organizations\Models\Organization;
use Illuminate\Foundation\Events\Dispatchable;

final readonly class OrganizationOwnershipTransferred
{
    use Dispatchable;

    public function __construct(public Organization $organization, public User $previousOwner, public User $newOwner) {}
}
