<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Listeners;

use App\Modules\Platform\Authorization\Events\PermissionGranted;
use App\Modules\Platform\Authorization\Events\PermissionRevoked;
use App\Modules\Platform\Authorization\Services\PermissionService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

final class InvalidateAuthorizationCache
{
    public function handle(PermissionGranted|PermissionRevoked $event): void
    {
        // Before the commit, another request could cache the old list again.
        DB::afterCommit(static fn () => Cache::forget(PermissionService::CACHE_KEY));
    }
}
