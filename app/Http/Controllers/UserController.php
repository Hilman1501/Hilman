<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    /**
     * Switch department untuk user super access (EDC & Plant 1)
     * User dengan super access bisa switch ke department lain untuk testing
     */
    public function switchDepartment(Request $request)
    {
        // Pastikan user adalah super access
        $user = Auth::user();
        $superDepartments = ['edc', 'plant 1 (tangerang)'];
        $normalizedUserDept = strtolower(trim($user->department));
        
        if (!in_array($normalizedUserDept, $superDepartments)) {
            Log::warning('Unauthorized department switch attempt', [
                'user_id' => $user->id,
                'department' => $user->department
            ]);
            
            return response()->json([
                'error' => 'Unauthorized. Only EDC or Plant 1 (Tangerang) users can switch departments.'
            ], 403);
        }

        // Validasi department
        $department = $request->input('department');
        $allowedDepartments = [
            'PPIC & Logistic',
            'Product Development & QA',
            'Sales & Marketing'
        ];

        if (!in_array($department, $allowedDepartments)) {
            return response()->json([
                'error' => 'Invalid department selected.'
            ], 400);
        }

        // Simpan department sementara di session
        session(['edc_role' => $department]);

        Log::info('Super access user switched department', [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'original_department' => $user->department,
            'switched_to' => $department
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Successfully switched to ' . $department,
            'department' => $department
        ]);
    }

    /**
     * Reset department ke original super access
     */
    public function resetDepartment(Request $request)
    {
        // Pastikan user adalah super access
        $user = Auth::user();
        $superDepartments = ['edc', 'plant 1 (tangerang)'];
        $normalizedUserDept = strtolower(trim($user->department));
        
        if (!in_array($normalizedUserDept, $superDepartments)) {
            Log::warning('Unauthorized department reset attempt', [
                'user_id' => $user->id,
                'department' => $user->department
            ]);
            
            return response()->json([
                'error' => 'Unauthorized. Only EDC or Plant 1 (Tangerang) users can reset departments.'
            ], 403);
        }

        // Hapus session edc_role
        session()->forget('edc_role');

        Log::info('Super access user reset department', [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'original_department' => $user->department
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Successfully reset to ' . $user->department . ' (All Access)'
        ]);
    }
}