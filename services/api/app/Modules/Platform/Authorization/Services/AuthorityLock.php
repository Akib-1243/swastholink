<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Services;

use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use LogicException;

/**
 * Advisory transaction locks that order authority checks against authority changes.
 *
 * - shared global (7101, 1): every authenticated request revalidating its actor;
 * - exclusive global (7101, 1): an administrator changing roles, permissions or an account;
 * - exclusive per actor (7102, key): a signed-in person's own authority writes, which still
 *   hold the shared global lock so an administrator's change waits for them.
 *
 * Acquire before any actor, resource or idempotency row. Released by commit or rollback.
 */
final class AuthorityLock
{
    private const int AUTHORITY_CLASS = 7101;

    private const int ACTOR_CLASS = 7102;

    public static function acquire(bool $exclusive): void
    {
        if (DB::transactionLevel() === 0) {
            throw new LogicException('Authority checks require a transaction.');
        }
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }
        DB::select($exclusive
            ? 'select pg_advisory_xact_lock(?, 1)' : 'select pg_advisory_xact_lock_shared(?, 1)', [self::AUTHORITY_CLASS]);
    }

    /** Serialise this actor's own authority writes without blocking other actors. */
    public static function acquireForActor(string $actorId): void
    {
        if (DB::transactionLevel() === 0) {
            throw new LogicException('Authority checks require a transaction.');
        }
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }
        DB::select('select pg_advisory_xact_lock_shared(?, 1)', [self::AUTHORITY_CLASS]);
        DB::select('select pg_advisory_xact_lock(?, ?)', [self::ACTOR_CLASS, self::actorKey($actorId)]);
    }

    /** A stable signed 32-bit key for one actor identifier. */
    private static function actorKey(string $actorId): int
    {
        $value = (int) hexdec(substr(hash('sha256', $actorId), 0, 8));

        return $value > 0x7FFFFFFF ? $value - 0x100000000 : $value;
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
