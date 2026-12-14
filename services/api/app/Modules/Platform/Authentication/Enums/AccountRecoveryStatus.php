<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Enums;

enum AccountRecoveryStatus: string
{
    case Pending = 'pending';
    case Completed = 'completed';
    case Expired = 'expired';
    case Failed = 'failed';

    public function isOpen(): bool
    {
        return $this === self::Pending;
    }

    public function isCompleted(): bool
    {
        return $this === self::Completed;
    }
}
