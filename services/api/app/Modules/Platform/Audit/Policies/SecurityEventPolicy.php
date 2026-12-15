<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Policies;

use App\Modules\Platform\Identity\Models\User;

final class SecurityEventPolicy
{
    public function __construct(private AuditLogPolicy $audit) {}

    /** People see their own activity; platform auditors see anyone's. */
    public function viewFor(User $actor, User $subject): bool
    {
        return $actor->id === $subject->id || $this->audit->viewAll($actor);
    }
}
