<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SidebarPermission;

class SidebarPermissionSeeder extends Seeder
{
    public function run()
    {
        $permissions = ['customer_menu', 'deal_menu', 'setting_menu'];

        foreach ($permissions as $viewName) {
            SidebarPermission::create([
                'role'   => 1,
                'view_name' => $viewName,
                'status'    => 'active',
            ]);
        }
    }
}
