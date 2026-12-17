<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Communication\Policies;

use App\Modules\SharedServices\Notifications\Enums\NotificationCategory;

final class CommunicationPreferencePolicy
{
    /** Security messages protect the account and the records, so nobody can turn them off. */
    public function turnOff(NotificationCategory $category): bool
    {
        return $category !== NotificationCategory::Security;
    }
}
