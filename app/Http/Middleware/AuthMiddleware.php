<?php

namespace App\Http\Middleware;

use App\App;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Router;
use Illuminate\Pipeline\Pipeline;

class AuthMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->is('/'))
        {
            return $next($request);
        }
        if (!Auth::check() && $request->routeIs(...App::getGuestRoutes()))
        {
            return $next($request);
        }
        if (!Auth::check())
        {
            return redirect()->route('login');
        }
        try 
        {
            $middleware = app(Router::class)->resolveMiddleware([
                'auth:sanctum',
                config('jetstream.auth_session'),
                'verified',
            ]);
            return app(Pipeline::class)
                ->send($request)
                ->through($middleware)
                ->then(fn ($request) => $next($request));
        } 
        catch (\Throwable $e) 
        {
            return redirect()->route('logout-redirect');
        }
    }
}