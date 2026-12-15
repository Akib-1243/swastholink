<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Events;

use App\Modules\Platform\Identity\Models\Person;
use Illuminate\Foundation\Events\Dispatchable;

final readonly class IdentityReconciled
{
    use Dispatchable;

    public function __construct(public Person $kept, public Person $closed) {}
}
