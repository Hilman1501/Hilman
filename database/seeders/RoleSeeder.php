<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run()
    {
        $roles = [
            ['name' => 'admin', 'display_name' => 'Administrator'],
            ['name' => 'sales_marketing', 'display_name' => 'Sales & Marketing'],
            ['name' => 'ppic_logistic', 'display_name' => 'PPIC & Logistic'],
            ['name' => 'product_dev_qa', 'display_name' => 'Product Development & QA'],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['name' => $role['name']], $role);
        }
    }
}