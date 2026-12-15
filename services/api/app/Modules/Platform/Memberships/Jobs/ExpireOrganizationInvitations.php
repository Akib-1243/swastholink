<?php

declare(strict_types=1);

namespace App\Modules\Platform\Memberships\Jobs;

use App\Modules\Platform\Memberships\Models\OrganizationInvitation;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/** Expired links are already refused; this closes them so they no longer count as open. */
final class ExpireOrganizationInvitations implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        OrganizationInvitation::query()->pending()->where('expires_at', '<=', now())->update(['revoked_at' => now()]);
    }
}
