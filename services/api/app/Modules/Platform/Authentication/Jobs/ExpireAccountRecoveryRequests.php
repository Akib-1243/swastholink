<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Jobs;

use App\Modules\Platform\Authentication\Models\AccountRecoveryRequest;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/** Expired reset tokens are already refused; this stops them from being kept. */
final class ExpireAccountRecoveryRequests implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        AccountRecoveryRequest::query()->expired()->delete();
    }
}
