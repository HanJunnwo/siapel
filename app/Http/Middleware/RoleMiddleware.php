<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     * Usage: Route::middleware(['role:admin']) atau Route::middleware(['role:user'])
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        foreach ($roles as $role) {
            if ($user->role === $role) {
                return $next($request);
            }
        }

        // Role tidak sesuai - redirect berdasarkan role user
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Akses ditolak.');
        }

        return redirect()->route('user.dashboard')
            ->with('error', 'Akses ditolak.');
    }
}
