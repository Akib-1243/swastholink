<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Jobs;

use App\Modules\Platform\Authorization\Models\BreakGlassAccess;
use App\Modules\Platform\Authorization\Models\TemporaryAccessGrant;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;

/** Close lapsed access in the lists. It already stopped working at its expiry time. */
final class ExpireTemporaryAccessGrants implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        TemporaryAccessGrant::query()->lapsed()->update(['ended_at' => DB::raw('expires_at')]);
        BreakGlassAccess::query()->lapsed()->update(['ended_at' => DB::raw('expires_at')]);
    }
}
