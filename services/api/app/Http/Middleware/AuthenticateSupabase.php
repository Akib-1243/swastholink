<?php

namespace App\Http\Middleware;

class AuthenticateSupabase
{
    public function handle($request, $next)
    {
        abort(503, 'Middleware not configured');
    }
}
