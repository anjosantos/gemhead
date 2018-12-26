<?php

namespace App\Http\Middleware;

use Closure;

class Gate
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        // if (!session('auth_test_password')) {
        //     return redirect('/testauth');
        // }
        return $next($request);
    }
}
