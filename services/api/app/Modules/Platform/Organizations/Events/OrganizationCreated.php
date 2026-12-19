<?php

declare(strict_types=1);

namespace App\Modules\Platform\Organizations\Events;

use App\Modules\Platform\Organizations\Models\Organization;
use Illuminate\Foundation\Events\Dispatchable;

final readonly class OrganizationCreated
{
    use Dispatchable;

    public function __construct(public Organization $organization, public string $ownerId) {}
}
