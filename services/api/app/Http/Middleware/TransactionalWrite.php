<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Modules\Platform\Authorization\Services\AuthorityLock;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

/** For database-only mutations whose audit trail must commit with the change. */
final class TransactionalWrite
{
    public function handle(Request $request, Closure $next, string $mode = 'success'): Response
    {
        $level = DB::transactionLevel();
        DB::beginTransaction();
        try {
            $this->lockAuthority($request);
            if (! $request->is('api/v1/auth/register', 'api/v1/auth/login', 'api/v1/auth/password/*')) {
                AuthorityLock::revalidate($request);
            }
            $response = $next($request);
            // Laravel's routing pipeline can render exceptions before returning to middleware.
            if ($response->isSuccessful() || ($mode === 'audit-denials' && $response->isClientError() && ! isset($response->exception))) {
                DB::commit();
            }

            return $response;
        } finally {
            if (DB::transactionLevel() > $level) {
                DB::rollBack($level);
            }
        }
    }

    /**
     * Authority changes made by an administrator take the global exclusive lock.
     * A signed-in person's own authority writes serialise per actor while still holding
     * the shared global lock, so a role or permission change waits for them to finish.
     */
    private function lockAuthority(Request $request): void
    {
        if ($request->is('api/v1/authorization/*', 'api/v1/platform/*')) {
            AuthorityLock::acquire(true);

            return;
        }
        $actor = $request->user();
        if ($actor !== null && $request->is('api/v1/memberships*', 'api/v1/workspaces*', 'api/v1/verification-requests/*',
            'api/v1/identity/accounts/*', 'api/v1/identity/people/*')) {
            AuthorityLock::acquireForActor((string) $actor->getAuthIdentifier());

            return;
        }
        AuthorityLock::acquire(false);
    }
}
