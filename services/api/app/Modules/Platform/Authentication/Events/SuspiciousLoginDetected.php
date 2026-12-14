<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Events;

use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

final readonly class SuspiciousLoginDetected
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public User $user,
        public ?string $ipAddress,
        public ?string $userAgent,
        public string $reasonCode,
    ) {}
}
