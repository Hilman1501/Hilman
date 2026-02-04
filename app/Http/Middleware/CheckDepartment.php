<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckDepartment
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$departments)
{
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    $user = Auth::user();

    // List department dengan super access
    $superDepartments = ['edc', 'plant 1 (tangerang)'];
    $normalizedUserDept = strtolower(trim($user->department));

    // Jika user dari department super access dan sedang switch role, pakai role dari session
    $userDept = $user->department;
    if (in_array($normalizedUserDept, $superDepartments) && session()->has('edc_role')) {
        $userDept = session('edc_role');
        \Log::info("Super access user acting as: {$userDept}", [
            'original_dept' => $user->department,
            'acting_as' => $userDept
        ]);
    }

    // Jika department adalah super access, lewati semua pembatasan
    if (in_array($normalizedUserDept, $superDepartments)) {
        \Log::info('Access GRANTED ✅ (Super access)', [
            'department' => $user->department,
            'user_id' => $user->id
        ]);
        return $next($request);
    }

    // Jika tidak ada department yang dispesifikasikan, izinkan akses
    if (empty($departments)) {
        return $next($request);
    }

    // Normalisasi department agar tidak sensitif huruf besar-kecil & spasi
    $normalizedUserDept = strtolower(trim($userDept));
    $normalizedAllowed = array_map(fn($d) => strtolower(trim($d)), $departments);

    // Log untuk debug
    \Log::info('=== CheckDepartment Middleware ===');
    \Log::info('User Department (raw): ' . $user->department);
    \Log::info('User Department (normalized): ' . $normalizedUserDept);
    \Log::info('Allowed Departments (normalized): ', $normalizedAllowed);

    if (in_array($normalizedUserDept, $normalizedAllowed)) {
        \Log::info('Access GRANTED ✅');
        return $next($request);
    }

    \Log::warning('Access DENIED ❌ for department: ' . $user->department);

    // Jika tidak memiliki akses, redirect dengan pesan error
    if ($request->expectsJson()) {
        return response()->json(['error' => 'You do not have permission to access this resource.'], 403);
    }

    return redirect()->route('tickets.index')
        ->with('error', 'You do not have permission to access this page.');
}
}
