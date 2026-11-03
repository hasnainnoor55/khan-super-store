<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Not logged in: send to the admin login page (and come back here afterwards)
        if (! $user) {
            if ($request->expectsJson()) {
                abort(401, 'Please log in.');
            }

            return redirect()->guest(route('admin.login'));
        }

        // Logged in, but a normal customer
        if (! $user->isAdmin()) {
            abort(403, 'You do not have permission to access the admin area.');
        }

        $response = $next($request);

        // Never let the browser keep admin pages (Back button after logout)
        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, private');
        $response->headers->set('Pragma', 'no-cache');

        return $response;
    }
}