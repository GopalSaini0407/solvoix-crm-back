<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class Authentication
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $guard = null): Response
    {
        if(\Auth::guard($guard)->check())
        {
            return $next($request);
        }
        else
        {
            if(Arr::first(Str::of($request->path())->explode('/')) == "api")
                return response()->json(['message'=>'Unauthorized access'],401);

            if(Arr::first(Str::of($request->path())->explode('/')) == "user")
                return redirect()->route('admin.login.index');

            if(Arr::first(Str::of($request->path())->explode('/')) == "admin")
                return redirect()->route('admin.login.index');
        }
    }
}
