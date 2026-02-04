<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SuperAccessDepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departmentsColumns = Schema::getColumnListing('departments');
        $rolesColumns = Schema::getColumnListing('roles');

        // ========== EDC DEPARTMENT ==========
        $edcData = [
            'code' => 'EDC',
            'name' => 'EDC',
            'is_active' => true,
        ];
        
        if (in_array('description', $departmentsColumns)) {
            $edcData['description'] = 'Electronic Data Capture - Full access department';
        }
        
        // Update or Insert EDC
        DB::table('departments')->updateOrInsert(
            ['code' => 'EDC'],
            array_merge($edcData, [
                'created_at' => now(),
                'updated_at' => now(),
            ])
        );
        
        echo "✓ EDC department created/updated\n";

        // ========== PLANT 1 (TANGERANG) DEPARTMENT ==========
        $plant1Data = [
            'code' => 'PLT1',
            'name' => 'Plant 1 (Tangerang)',
            'is_active' => true,
        ];
        
        if (in_array('description', $departmentsColumns)) {
            $plant1Data['description'] = 'Plant 1 Tangerang - Full access department';
        }
        
        // Update or Insert Plant 1
        DB::table('departments')->updateOrInsert(
            ['code' => 'PLT1'],
            array_merge($plant1Data, [
                'created_at' => now(),
                'updated_at' => now(),
            ])
        );
        
        echo "✓ Plant 1 (Tangerang) department created/updated\n";

        // ========== EDC ROLES ==========
        
        // Manager EDC Role
        $managerEdcData = [
            'name' => 'manager_edc',
        ];
        
        if (in_array('display_name', $rolesColumns)) {
            $managerEdcData['display_name'] = 'Manager EDC';
        }
        if (in_array('description', $rolesColumns)) {
            $managerEdcData['description'] = 'Manager of EDC Department - Full system access';
        }
        
        DB::table('roles')->updateOrInsert(
            ['name' => 'manager_edc'],
            array_merge($managerEdcData, [
                'created_at' => now(),
                'updated_at' => now(),
            ])
        );
        
        echo "✓ Manager EDC role created/updated\n";

        // Staff EDC Role
        $staffEdcData = [
            'name' => 'staff_edc',
        ];
        
        if (in_array('display_name', $rolesColumns)) {
            $staffEdcData['display_name'] = 'Staff EDC';
        }
        if (in_array('description', $rolesColumns)) {
            $staffEdcData['description'] = 'Staff of EDC Department - Full system access';
        }
        
        DB::table('roles')->updateOrInsert(
            ['name' => 'staff_edc'],
            array_merge($staffEdcData, [
                'created_at' => now(),
                'updated_at' => now(),
            ])
        );
        
        echo "✓ Staff EDC role created/updated\n";

        // ========== PLANT 1 ROLES ==========
        
        // Manager Plant 1 Role
        $managerPlant1Data = [
            'name' => 'manager_plant1',
        ];
        
        if (in_array('display_name', $rolesColumns)) {
            $managerPlant1Data['display_name'] = 'Manager Plant 1';
        }
        if (in_array('description', $rolesColumns)) {
            $managerPlant1Data['description'] = 'Manager of Plant 1 (Tangerang) - Full system access';
        }
        
        DB::table('roles')->updateOrInsert(
            ['name' => 'manager_plant1'],
            array_merge($managerPlant1Data, [
                'created_at' => now(),
                'updated_at' => now(),
            ])
        );
        
        echo "✓ Manager Plant 1 role created/updated\n";

        // Staff Plant 1 Role
        $staffPlant1Data = [
            'name' => 'staff_plant1',
        ];
        
        if (in_array('display_name', $rolesColumns)) {
            $staffPlant1Data['display_name'] = 'Staff Plant 1';
        }
        if (in_array('description', $rolesColumns)) {
            $staffPlant1Data['description'] = 'Staff of Plant 1 (Tangerang) - Full system access';
        }
        
        DB::table('roles')->updateOrInsert(
            ['name' => 'staff_plant1'],
            array_merge($staffPlant1Data, [
                'created_at' => now(),
                'updated_at' => now(),
            ])
        );
        
        echo "✓ Staff Plant 1 role created/updated\n";

        // ========== RESET SEQUENCES ==========
        // Ini penting untuk PostgreSQL agar ID sequence tidak conflict
        try {
            DB::statement("SELECT setval('departments_id_seq', (SELECT COALESCE(MAX(id), 1) FROM departments), true)");
            echo "✓ Departments sequence reset\n";
        } catch (\Exception $e) {
            echo "⚠ Could not reset departments sequence (might not be PostgreSQL)\n";
        }
        
        try {
            DB::statement("SELECT setval('roles_id_seq', (SELECT COALESCE(MAX(id), 1) FROM roles), true)");
            echo "✓ Roles sequence reset\n";
        } catch (\Exception $e) {
            echo "⚠ Could not reset roles sequence (might not be PostgreSQL)\n";
        }

        echo "\n✅ Super Access Departments and Roles seeding completed!\n";
    }
}