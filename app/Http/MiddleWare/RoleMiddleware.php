<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if (!in_array($user->role, $roles)) {
            return match ($user->role) {
                'admin' => redirect()->route('dashboard'),
                'chef' => redirect()->route('chef.dashboard'),
                'cashier' => redirect()->route('pos.index'),
                default => redirect()->route('login'),
            };
        }

        return $next($request);
    }
}