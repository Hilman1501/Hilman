<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{

public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

    if (!$user) {
        Log::warning('Unauthorized: No authenticated user');
        abort(403, 'Unauthorized');
    }

    $role = $user->getPrimaryRoleAttribute();  // Ambil role string (misalnya "admin", "staff_hcca")

    Log::info('User Role:', ['role' => $role]);

    // Hanya cek jika ada role yang diberikan ke middleware
    if (!empty($roles) && !in_array($role, $roles)) {
        Log::warning('Unauthorized role access attempt', [
            'role' => $role,
            'allowed_roles' => $roles,
            'current_route' => $request->route()->getName(), // Lebih akurat
        ]);
        abort(403, 'Unauthorized');
    }

    return $next($request);
    }



}
