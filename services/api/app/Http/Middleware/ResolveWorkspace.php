<?php

namespace App\Http\Middleware;

class ResolveWorkspace
{
    public function handle($request, $next)
    {
        abort(503, 'Middleware not configured');
    }
}
