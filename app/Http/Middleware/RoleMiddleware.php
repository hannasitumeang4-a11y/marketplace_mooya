<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pemakaian di route: ->middleware(RoleMiddleware::class . ':mitra,admin')
 */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['message' => 'Silakan login terlebih dahulu.'], 401);
        }
        if (! $user->is_active) {
            return response()->json(['message' => 'Akun Anda dinonaktifkan.'], 403);
        }
        if (! in_array($user->role, $roles, true)) {
            return response()->json(['message' => 'Anda tidak punya akses ke fitur ini.'], 403);
        }

        return $next($request);
    }
}
