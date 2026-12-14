<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Modules\Platform\Identity\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

final class EnsureAccountIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user instanceof User) {
            return $next($request);
        }

        if ($user->status !== 'active') {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            abort(403, 'Account is not active.');
        }

        $sessionEpoch = (int) $request->session()->get('session_epoch', 0);
        if ($sessionEpoch > 0 && $sessionEpoch !== (int) $user->session_epoch) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            abort(401, 'Session has been revoked.');
        }

        return $next($request);
    }
}
