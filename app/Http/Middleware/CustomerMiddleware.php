<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Support\Facades\Auth;

class CustomerMiddleware {
    public function handle($request, Closure $next) {
        if (!Auth::check() || Auth::user()->UserType !== 'Customer') {
            return redirect('/login');
        }
        return $next($request);
    }
}
