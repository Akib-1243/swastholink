<?php

declare(strict_types=1);

namespace App\Http\Middleware;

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
}
