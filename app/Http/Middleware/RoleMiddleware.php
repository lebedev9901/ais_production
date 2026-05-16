<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! auth()->check()) {
            return redirect()->route('mobile.login');
        }

        if (! in_array(auth()->user()->role, $roles, true)) {
            return $this->redirectByRole();
        }
        return $next($request);
    }

    private function redirectByRole()
    {
        return match (auth()->user()->role) {
            'admin', 'global_manager' => redirect()->route('admin.dashboard'),
            'master' => redirect()->route('master.dashboard'),
            'worker' => redirect()->route('mobile.tasks.index'),
            default => abort(403),
        };
    }
}
