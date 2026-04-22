<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class WebAuthMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('api_token')) {
            return redirect()->route('login')
                ->with('error', 'Debes iniciar sesión para acceder.');
        }
        return $next($request);
    }
}
