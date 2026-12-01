<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class JagaFlashLive
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->headers->has('X-Live')) {
            $request->session()->reflash();
        }

        return $next($request);
    }
}
