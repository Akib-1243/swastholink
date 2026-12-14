<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Events;

use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

final readonly class AccountDeactivated
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public User $user,
        public string $reasonCode,
    ) {}
}
