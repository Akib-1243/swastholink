<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Policies;

use App\Modules\Platform\Identity\Models\Person;
use App\Modules\Platform\Identity\Models\User;

final class PersonPolicy
{
    public function __construct(private AccountPolicy $accounts) {}

    public function view(User $actor): bool
    {
        return $this->accounts->directory($actor);
    }

    /** Closing the duplicate needs the same right as closing any account. */
    public function reconcile(User $actor, Person $duplicate): bool
    {
        return $this->accounts->manage($actor, $duplicate);
    }
}
