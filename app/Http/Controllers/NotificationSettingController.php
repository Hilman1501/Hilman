<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\EmailNotificationSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class NotificationSettingController extends Controller
{
    /**
     * Display notification settings page
     * Only accessible by managers (manager_logistik, manager_pdqa) OR EDC
     */
    public function index()
    {
        $user = Auth::user();
        
        // Check if user is manager or EDC
        if (!$this->isManager($user)) {
            abort(403, 'Unauthorized access - Only department managers can access this page');
        }

        Log::info('Notification Settings Page Accessed', [
            'user_id' => $user->id,
            'department' => $user->department,
            'is_edc' => strtolower(trim($user->department)) === 'edc',
            'acting_as' => session('edc_role', null),
            'roles' => $user->role_names
        ]);

        return view('notifications.settings');
    }
    /**
     * Get notification settings for department users (API)
     * SIMPLIFIED: Notifikasi per department, role badge hanya untuk UI
     */
    public function getDepartmentSettings()
    {
        try {
            $user = Auth::user();
            
            // Tentukan department yang akan dikelola
            $targetDepartment = $user->department;
            
            // Jika user dari super access department dan sedang switch role, gunakan role dari session
            $superDepartments = ['edc', 'plant 1 (tangerang)'];
            $normalizedUserDept = strtolower(trim($user->department));
            
            if (in_array($normalizedUserDept, $superDepartments) && session()->has('edc_role')) {
                $targetDepartment = session('edc_role');
            }
            
            Log::info('Getting department settings (simplified)', [
                'user_id' => $user->id,
                'user_department' => $user->department,
                'target_department' => $targetDepartment,
                'is_super_access' => in_array($normalizedUserDept, $superDepartments),
                'roles' => $user->role_names
            ]);
            
            // Check if user is manager or super access
            if (!$this->isManager($user)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access - Only managers can view settings'
                ], 403);
            }

            // Get users from target department
            $departmentUsers = User::where('department', $targetDepartment)
                ->with('roles')
                ->orderBy('name', 'asc')
                ->get();

            Log::info('Found department users', [
                'count' => $departmentUsers->count(),
                'department' => $targetDepartment
            ]);

            // Definisi role groups untuk UI badge saja
            $deliveryRoles = ['staff_delivery', 'spv_delivery'];
            $packagingRoles = ['staff_logistik', 'spv_logistik'];

            $usersData = $departmentUsers->map(function($u) use ($deliveryRoles, $packagingRoles) {
                // Get settings dari database
                $settings = EmailNotificationSetting::where('user_id', $u->id)->first();
                
                // Get role names
                $roles = $u->roles->pluck('name')->toArray();
                $primaryRole = $roles[0] ?? null;
                
                // Determine role group dan label untuk UI SAJA (tidak untuk filter notifikasi)
                $roleGroup = 'general';
                $roleLabel = 'General';
                $roleBadgeClass = 'general';
                
                // Cek apakah user punya salah satu delivery role
                if (!empty(array_intersect($roles, $deliveryRoles))) {
                    $roleGroup = 'delivery';
                    $roleLabel = 'Delivery';
                    $roleBadgeClass = 'delivery';
                } 
                // Cek apakah user punya salah satu packaging role
                elseif (!empty(array_intersect($roles, $packagingRoles))) {
                    $roleGroup = 'packaging';
                    $roleLabel = 'Packaging';
                    $roleBadgeClass = 'packaging';
                }
                
                // Default settings jika belum ada
                $settingsData = [
                    'receive_ticket_created' => $settings ? $settings->receive_ticket_created : true,
                    'receive_ticket_feedback' => $settings ? $settings->receive_ticket_feedback : true,
                    'receive_ticket_approved' => $settings ? $settings->receive_ticket_approved : true,
                    'is_active' => $settings ? $settings->is_active : true,
                ];
                
                Log::debug('User settings', [
                    'user_id' => $u->id,
                    'name' => $u->name,
                    'roles' => $roles,
                    'role_group' => $roleGroup,
                    'role_label' => $roleLabel,
                    'is_active' => $settingsData['is_active'],
                    'has_settings' => $settings ? 'yes' : 'no'
                ]);
                
                return [
                    'id' => $u->id,
                    'name' => $u->name,
                    'id_card' => $u->id_card,
                    'email' => $u->email,
                    'department' => $u->department,
                    'roles' => $roles,
                    'primary_role' => $primaryRole,
                    'role_group' => $roleGroup, // Hanya untuk UI
                    'role_label' => $roleLabel, // Hanya untuk UI
                    'role_badge_class' => $roleBadgeClass, // Hanya untuk UI
                    'settings' => $settingsData
                ];
            });

            Log::info('Returning users data (simplified)', [
                'count' => $usersData->count(),
                'note' => 'Role badge for UI only, notifications sent to all active users in department'
            ]);

            return response()->json([
                'success' => true,
                'users' => $usersData
            ]);

        } catch (\Exception $e) {
            Log::error('Get department settings error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to load settings: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update notification settings for a user
     * Only managers or EDC can update
     */
    public function updateUserSettings(Request $request, $userId)
    {
        try {
            $currentUser = Auth::user();
            $targetUser = User::findOrFail($userId);

            Log::info('Updating user settings', [
                'current_user' => $currentUser->id,
                'target_user' => $userId,
                'is_edc' => strtolower(trim($currentUser->department)) === 'edc'
            ]);

            // Validasi: hanya manager atau EDC yang bisa update
            if (!$this->isManager($currentUser)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access - Only managers can update settings'
                ], 403);
            }

            // Tentukan department yang sedang dikelola
            $managedDepartment = $currentUser->department;
            
            // Jika EDC dan sedang switch role, gunakan role dari session
            if (strtolower(trim($currentUser->department)) === 'edc' && session()->has('edc_role')) {
                $managedDepartment = session('edc_role');
            }

            // Validasi: hanya bisa update user di department yang sedang dikelola
            if ($targetUser->department !== $managedDepartment) {
                return response()->json([
                    'success' => false,
                    'message' => 'You can only manage users in your current department'
                ], 403);
            }

            $validated = $request->validate([
                'receive_ticket_created' => 'required|boolean',
                'receive_ticket_feedback' => 'required|boolean',
                'receive_ticket_approved' => 'required|boolean',
                'is_active' => 'required|boolean',
            ]);

            // Create or update notification settings
            $settings = EmailNotificationSetting::updateOrCreate(
                ['user_id' => $userId],
                $validated
            );

            Log::info('Settings updated successfully', [
                'user_id' => $userId,
                'settings' => $validated
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Notification settings updated successfully',
                'settings' => $settings
            ]);

        } catch (\Exception $e) {
            Log::error('Update notification settings error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to update settings: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk update notification settings
     * Only managers or EDC can bulk update
     */
    public function bulkUpdate(Request $request)
    {
        try {
            $currentUser = Auth::user();
            
            // Tentukan department yang sedang dikelola
            $managedDepartment = $currentUser->department;
            
            // Jika EDC dan sedang switch role, gunakan role dari session
            if (strtolower(trim($currentUser->department)) === 'edc' && session()->has('edc_role')) {
                $managedDepartment = session('edc_role');
            }
            
            Log::info('Bulk update started (simplified)', [
                'user_id' => $currentUser->id,
                'user_department' => $currentUser->department,
                'managed_department' => $managedDepartment,
                'is_edc' => strtolower(trim($currentUser->department)) === 'edc',
                'note' => 'Settings apply to all users, no role filtering'
            ]);
            
            // Check if user is manager or EDC
            if (!$this->isManager($currentUser)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access - Only managers can bulk update'
                ], 403);
            }

            $validated = $request->validate([
                'users' => 'required|array',
                'users.*.user_id' => 'required|integer',
                'users.*.receive_ticket_created' => 'required|boolean',
                'users.*.receive_ticket_feedback' => 'required|boolean',
                'users.*.receive_ticket_approved' => 'required|boolean',
                'users.*.is_active' => 'required|boolean',
            ]);

            // Use transaction
            DB::connection('pgsql')->beginTransaction();
            
            $updatedCount = 0;
            $skippedCount = 0;

            foreach ($validated['users'] as $userData) {
                $targetUser = User::find($userData['user_id']);
                
                if (!$targetUser) {
                    $skippedCount++;
                    Log::warning('User not found', ['user_id' => $userData['user_id']]);
                    continue;
                }
                
                // Validasi department sesuai managed department
                if ($targetUser->department !== $managedDepartment) {
                    $skippedCount++;
                    Log::warning('Skipped user from different department', [
                        'user_id' => $userData['user_id'],
                        'user_dept' => $targetUser->department,
                        'managed_dept' => $managedDepartment
                    ]);
                    continue;
                }

                // Update settings
                EmailNotificationSetting::updateOrCreate(
                    ['user_id' => $userData['user_id']],
                    [
                        'receive_ticket_created' => $userData['receive_ticket_created'],
                        'receive_ticket_feedback' => $userData['receive_ticket_feedback'],
                        'receive_ticket_approved' => $userData['receive_ticket_approved'],
                        'is_active' => $userData['is_active'],
                    ]
                );
                
                $updatedCount++;
            }

            DB::connection('pgsql')->commit();
            
            Log::info('Bulk update completed (simplified)', [
                'updated' => $updatedCount,
                'skipped' => $skippedCount
            ]);

            return response()->json([
                'success' => true,
                'message' => "Successfully updated {$updatedCount} user(s)" . 
                            ($skippedCount > 0 ? " (skipped {$skippedCount})" : "")
            ]);

        } catch (\Exception $e) {
            DB::connection('pgsql')->rollBack();
            
            Log::error('Bulk update notification settings error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to update settings: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Helper method: Check if user is a manager OR EDC
     * PPIC & Logistic: manager_logistik
     * Product Development & QA: manager_pdqa
     * EDC: BYPASS (no role check needed)
     */
    private function isManager($user)
{
    // BYPASS untuk department super access
    $superDepartments = ['edc', 'plant 1 (tangerang)'];
    if (in_array(strtolower(trim($user->department)), $superDepartments)) {
        Log::info('isManager: Super access user detected, granting access', [
            'user_id' => $user->id,
            'department' => $user->department,
            'acting_as' => session('edc_role', 'All Access')
        ]);
        return true;
    }
    
    // Cek department dan role untuk non-super access
    $managerRoles = ['manager_logistik', 'manager_pdqa'];
    
    // User harus dari PPIC & Logistic atau Product Development & QA
    if (!in_array($user->department, ['PPIC & Logistic', 'Product Development & QA'])) {
        return false;
    }
    
    // Cek apakah user punya salah satu manager role
    return $user->hasAnyRole($managerRoles);
}
}