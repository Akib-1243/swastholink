<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Services;

use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use LogicException;

/** Acquire before any actor, resource or idempotency row. Released by commit or rollback. */
final class AuthorityLock
{
    public static function acquire(bool $exclusive): void
    {
        if (DB::transactionLevel() === 0) {
            throw new LogicException('Authority checks require a transaction.');
        }
        if (DB::getDriverName() === 'pgsql') {
            DB::select($exclusive
                ? 'select pg_advisory_xact_lock(7101, 1)'
                : 'select pg_advisory_xact_lock_shared(7101, 1)');
        }
    }

    public static function revalidate(Request $request): void
    {
        $actor = $request->user();
        if (! $actor instanceof User) {
            return;
        }
        $current = User::query()->lockForUpdate()->findOrFail($actor->id);
        abort_unless($current->status === 'active' && $current->session_epoch === $actor->session_epoch, 401);
        if (config('session.driver') === 'database' && $request->hasSession() && $request->session()->has(Auth::guard('web')->getName())) {
            abort_unless(DB::table(config('session.table'))->where('id', $request->session()->getId())
                ->where('user_id', $actor->id)->exists(), 401);
        }
        $actor->setRawAttributes($current->getAttributes(), true)->unsetRelations();
    }
}
