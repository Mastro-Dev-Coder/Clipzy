<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ExtendRememberSession
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->get('remember_me')) {
            config(['session.lifetime' => (int) config('clipzy.auth.remember_lifetime', 43200)]);
        }

        return $next($request);
    }
}
