<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return redirect()->route('admin.login');
        }

        if ($request->user()->is_admin !== true) {
            return redirect()->route('admin.login')->withErrors([
                'email' => 'This account is not authorised for the admin panel. Sign in with an admin account.',
            ]);
        }

        return $next($request);
    }
}
