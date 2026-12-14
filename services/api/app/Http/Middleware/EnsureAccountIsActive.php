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
            $this->terminateSession($request);
            abort(403, 'Account is not active.');
        }

        if ($request->hasSession()) {
            $sessionEpoch = (int) $request->session()->get('session_epoch', 0);
            $authenticated = $request->session()->has(Auth::guard('web')->getName());
            if (($sessionEpoch > 0 || $authenticated) && $sessionEpoch !== (int) $user->session_epoch) {
                $this->terminateSession($request);
                abort(401, 'Session has been revoked.');
            }
        }

        return $next($request);
    }

    private function terminateSession(Request $request): void
    {
        if ($request->hasSession()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }
    }
}
