<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsSuperAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->is_super_admin) {
            return $next($request);
        }

        return to_route('auth-user.dashboard.index')->with('flash_message', [
            'message' => "warning",
            'status'  => __('You are not authorized to access.'),
        ]);
    }
}
