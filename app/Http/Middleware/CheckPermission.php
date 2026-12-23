<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     * Supports pipe-separated OR-permissions: middleware('permission:perm-a|perm-b')
     */
    public function handle(Request $request, Closure $next, string $permissions): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $required = array_values(array_filter(array_map('trim', explode('|', $permissions))));

        if (empty($required) || $user->hasAnyPermission($required)) {
            return $next($request);
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda tidak memiliki hak akses untuk aktivitas ini.',
            ], 403);
        }

        return abort(403, 'Access denied: Anda tidak memiliki permission yang diperlukan.');
    }
}
