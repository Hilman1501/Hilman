<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckManager
{
    public function handle(Request $request, Closure $next): Response
{
    if (!Auth::check()) {
        return redirect('/login-by-hmac');
    }

    $user = Auth::user();
    
    // BYPASS untuk department super access
    $superDepartments = ['edc', 'plant 1 (tangerang)'];
    if (in_array(strtolower(trim($user->department)), $superDepartments)) {
        \Log::info('CheckManager: Super access user granted', [
            'user_id' => $user->id,
            'department' => $user->department,
            'acting_as' => session('edc_role', 'All Access')
        ]);
        return $next($request);
    }
    
    // Check department untuk non-super access
    if (!in_array($user->department, ['PPIC & Logistic', 'Product Development & QA'])) {
        abort(403, 'Unauthorized access');
    }

    // Check manager role untuk non-super access
    $managerRoles = ['manager_logistik', 'manager_pdqa'];
    $userRoles = $user->roles->pluck('name')->toArray();
    
    if (empty(array_intersect($userRoles, $managerRoles))) {
        abort(403, 'Unauthorized - Manager only');
    }

    return $next($request);
}
}