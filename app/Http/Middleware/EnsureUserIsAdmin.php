<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Restrict route access to authenticated administrator accounts.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return redirect()->route('admin.login')
                ->with('error', 'Please sign in with an administrator account to access this area.');
        }

        if (! $request->user()->isAdmin()) {
            abort(403, 'Access denied. Administrator privileges are required.');
        }

        return $next($request);
    }
}
