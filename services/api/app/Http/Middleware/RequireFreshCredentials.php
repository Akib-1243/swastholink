<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Modules\Platform\Authentication\Services\SessionPolicy;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class RequireFreshCredentials
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->hasVerifiedEmail() && SessionPolicy::fresh($request), 403, 'Verify your email and confirm your password.');

        return $next($request);
    }
}
