<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $rolesColumns = Schema::getColumnListing('roles');
        $departmentsColumns = Schema::getColumnListing('departments');

        // ===============================
        // Department EDC
        // ===============================
        $deptData = [
            'name' => 'EDC',
            'is_active' => true,
            'updated_at' => now(),
        ];

        if (in_array('description', $departmentsColumns)) {
            $deptData['description'] = 'Electronic Data Capture - Full access department';
        }

        DB::table('departments')->updateOrInsert(
            ['code' => 'EDC'],   // UNIQUE KEY
            array_merge($deptData, [
                'created_at' => now(),
            ])
        );

        // ===============================
        // Role: Manager EDC
        // ===============================
        $managerRoleData = [
            'updated_at' => now(),
        ];

        if (in_array('display_name', $rolesColumns)) {
            $managerRoleData['display_name'] = 'Manager EDC';
        }
        if (in_array('description', $rolesColumns)) {
            $managerRoleData['description'] = 'Manager of EDC Department';
        }

        DB::table('roles')->updateOrInsert(
            ['name' => 'manager_edc'],
            array_merge($managerRoleData, [
                'created_at' => now(),
            ])
        );

        // ===============================
        // Role: Staff EDC
        // ===============================
        $staffRoleData = [
            'updated_at' => now(),
        ];

        if (in_array('display_name', $rolesColumns)) {
            $staffRoleData['display_name'] = 'Staff EDC';
        }
        if (in_array('description', $rolesColumns)) {
            $staffRoleData['description'] = 'Staff of EDC Department';
        }

        DB::table('roles')->updateOrInsert(
            ['name' => 'staff_edc'],
            array_merge($staffRoleData, [
                'created_at' => now(),
            ])
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Delete EDC roles
        DB::table('roles')->whereIn('name', ['manager_edc', 'staff_edc'])->delete();
        
        // Delete EDC department
        DB::table('departments')->where('code', 'EDC')->delete();
    }
};