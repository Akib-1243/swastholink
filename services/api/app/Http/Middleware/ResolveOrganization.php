<?php

namespace App\Http\Middleware;

class ResolveOrganization
{
    public function handle($request, $next)
    {
        abort(503, 'Middleware not configured');
    }
}
