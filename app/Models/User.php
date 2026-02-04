<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    
    protected $connection = 'shared';

    protected $fillable = [
        'name',
        'email',
        'password',
        'id_card',
        'department',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Check if user can create tickets
     */
    public function canCreateTicket()
    {
        return $this->department === 'Sales & Marketing';
    }

    /**
     * Check if user can give feedback
     */
    public function canGiveFeedback()
    {
        return in_array($this->department, ['PPIC & Logistic', 'Product Development & QA']);
    }

    /**
     * Check if user can access dashboard
     */
    public function canAccessDashboard()
    {
        return in_array($this->department, ['PPIC & Logistic', 'Product Development & QA']);
    }

    /**
     * Relasi ke Tickets yang dibuat user ini
     */
    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'created_by');
    }

    /**
     * Relasi ke Tickets yang di-assign ke user ini
     */
    public function assignedTickets()
    {
        return $this->hasMany(Ticket::class, 'assigned_to');
    }
    
    /**
     * Relasi ke Roles
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_roles')->withPivot('role_id');
    }

    /**
     * Get primary role attribute
     */
    public function getPrimaryRoleAttribute()
    {
        return $this->roles->first()?->name;
    }

    /**
     * Get role attribute
     */
    public function getRoleAttribute()
    {
        return $this->primary_role;
    }

    /**
     * Get email notification setting
     */
    public function getEmailNotificationSettingAttribute()
    {
        return EmailNotificationSetting::where('user_id', $this->id)->first();
    }

    /**
     * Helper method untuk cek apakah user harus menerima email
     * Mempertimbangkan target_role dari complain_group
     */
    public function shouldReceiveEmail($type, $targetRole = null)
    {
        $setting = $this->email_notification_setting;
        
        if (!$setting) {
            // Default: terima semua jika belum ada setting
            return $this->matchesTargetRole($targetRole);
        }
        
        // Cek apakah setting aktif
        if (!$setting->is_active) {
            return false;
        }
        
        // Cek apakah user role cocok dengan target_role
        if (!$this->matchesTargetRole($targetRole)) {
            return false;
        }
        
        // Cek setting berdasarkan tipe notifikasi
        return $setting->shouldReceiveEmail($type);
    }
    
    /**
     * Helper method untuk cek apakah user role cocok dengan target_role
     * Support multiple roles (Delivery & Packaging groups)
     */
    private function matchesTargetRole($targetRole)
    {
        // Jika tidak ada target role, berarti untuk semua user di department
        if (!$targetRole) {
            return true;
        }
        
        // Definisi role groups
        $deliveryRoles = ['staff_delivery', 'spv_delivery'];
        $packagingRoles = ['staff_logistik', 'spv_logistik'];
        
        // Get user roles
        $userRoles = $this->roles->pluck('name')->toArray();
        
        // Cek apakah target_role adalah salah satu dari delivery atau packaging roles
        if (in_array($targetRole, $deliveryRoles)) {
            // Jika target adalah delivery group, cek apakah user punya salah satu delivery role
            return !empty(array_intersect($userRoles, $deliveryRoles));
        }
        
        if (in_array($targetRole, $packagingRoles)) {
            // Jika target adalah packaging group, cek apakah user punya salah satu packaging role
            return !empty(array_intersect($userRoles, $packagingRoles));
        }
        
        // Jika target_role spesifik, cek exact match
        return in_array($targetRole, $userRoles);
    }
    
    /**
     * Helper method untuk get/create default settings
     */
    public function getOrCreateNotificationSettings()
    {
        $setting = $this->email_notification_setting;
        
        if (!$setting) {
            $setting = EmailNotificationSetting::create([
                'user_id' => $this->id,
                'receive_ticket_created' => true,
                'receive_ticket_feedback' => true,
                'receive_ticket_approved' => true,
                'is_active' => true,
            ]);
        }
        
        return $setting;
    }

    /**
     * Helper method untuk cek apakah user punya role tertentu
     */
    public function hasRole($roleName)
    {
        return $this->roles->contains('name', $roleName);
    }
    
    /**
     * Helper method untuk cek apakah user punya salah satu role dari array
     */
    public function hasAnyRole($roleNames)
    {
        return $this->roles->whereIn('name', $roleNames)->isNotEmpty();
    }

    /**
     * Helper method untuk cek apakah user adalah Packaging staff
     * (staff_logistik OR spv_logistik)
     */
    public function isPackagingStaff()
    {
        return $this->hasAnyRole(['staff_logistik', 'spv_logistik']);
    }

    /**
     * Helper method untuk cek apakah user adalah Delivery staff
     * (staff_delivery OR spv_delivery)
     */
    public function isDeliveryStaff()
    {
        return $this->hasAnyRole(['staff_delivery', 'spv_delivery']);
    }

    /**
     * Get role names as array
     */
    public function getRoleNamesAttribute()
    {
        return $this->roles->pluck('name')->toArray();
    }
    
    /**
     * Get role group (Delivery/Packaging/General)
     */
    public function getRoleGroupAttribute()
    {
        if ($this->isDeliveryStaff()) {
            return 'delivery';
        }
        
        if ($this->isPackagingStaff()) {
            return 'packaging';
        }
        
        return 'general';
    }

    /**
     * Helper method untuk cek apakah user adalah manager
     * PPIC & Logistic: manager_logistik
     * Product Development & QA: manager_pdqa
     */
    public function isManager()
{
    // BYPASS untuk EDC dan Plant 1 (Tangerang) - Super access ke semua department
    $superDepartments = ['edc', 'plant 1 (tangerang)'];
    if (in_array(strtolower(trim($this->department)), $superDepartments)) {
        return true;
    }
    
    $managerRoles = ['manager_logistik', 'manager_pdqa'];
    
    // User harus dari department yang benar
    if (!in_array($this->department, ['PPIC & Logistic', 'Product Development & QA'])) {
        return false;
    }
    
    return $this->hasAnyRole($managerRoles);
}

    /**
     * Helper method untuk cek apakah user bisa akses notification settings
     */
    public function canManageNotifications()
    {
        return $this->isManager();
    }
}