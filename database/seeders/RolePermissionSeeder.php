<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions
        $userPermissions = [
            'system_users.index',   // View
            'system_users.create',  // Create new
            'system_users.store',   // Store new
            'system_users.show',    // View individual
            'system_users.edit',    // Edit
            'system_users.update',  // Update
            'system_users.destroy', // Delete
        ];

        $rolePermissions = [
            'roles.index',   // View
            'roles.create',  // Create new
            'roles.store',   // Store new
            'roles.show',    // View individual
            'roles.edit',    // Edit
            'roles.update',  // Update
            'roles.destroy', // Delete
        ];

        $permissionPermissions = [
            'permissions.index',   // View
            'permissions.create',  // Create new
            'permissions.store',   // Store new
            'permissions.show',    // View individual
            'permissions.edit',    // Edit
            'permissions.update',  // Update
            'permissions.destroy', // Delete
        ];

        $customerPermissions = [
            'customers.index',   // View
            'customers.create',  // Create new
            'customers.store',   // Store new
            'customers.show',    // View individual
            'customers.edit',    // Edit
            'customers.update',  // Update
            'customers.destroy', // Delete
            'customers.filter', // filter customer
            'customers.export.pdf', // filter customer
            'customers.export.excel', // filter customer
            'customer_memos.memo', // customer memo
            'customer_memos.memo.store', // customer memo store
            'customer_memos.memo.edit', // customer memo edit
            'customer_memos.memo.update', // customer memo update
            'customer_memos.memo.destroy', // customer memo destroy
            'customers.deleteSelected', // customer delete selected
            'customers.markRead', // customer mark as read

        ];

        $planPermissions = [
            'plans.index',   // View
            'plans.create',  // Create new
            'plans.store',   // Store new
            'plans.show',    // View individual
            'plans.edit',    // Edit
            'plans.update',  // Update
            'plans.destroy', // Delete
            'plans.filter', // filter plan
            'plans.export.pdf', // filter plan
            'plans.export.excel', // filter plan
            'plan_memos.memo', // plan memo
            'plan_memos.memo.store', // plan memo store
            'plan_memos.memo.edit', // plan memo edit
            'plan_memos.memo.update', // plan memo update
            'plan_memos.memo.destroy', // plan memo destroy
            'plans.deleteSelected', // plan delete selected
            'plans.markRead', // plan mark as read

        ];

        $dealsPermissions = [
            'deals.index',   // View
            'deals.create',  // Create new
            'deals.store',   // Store new
            'deals.show',    // View individual
            'deals.edit',    // Edit
            'deals.update',  // Update
            'deals.destroy', // Delete
        ];

        $permissionPermissions = [
            'permissions.index',   // View
            'permissions.create',  // Create new
            'permissions.store',   // Store new
            'permissions.show',    // View individual
            'permissions.edit',    // Edit
            'permissions.update',  // Update
            'permissions.destroy', // Delete
        ];

        $sidebarPermissions = [
            'sidebar_permissions.index',   // View
            'sidebar_permissions.create',  // Create new
            'sidebar_permissions.store',   // Store new
            'sidebar_permissions.show',    // View individual
            'sidebar_permissions.edit',    // Edit
            'sidebar_permissions.update',  // Update
            'sidebar_permissions.destroy', // Delete
        ];

        foreach ($userPermissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'module' => 'User'
            ]);
        }
        foreach ($customerPermissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'module' => 'Customer'
            ]);
        }
        foreach ($planPermissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'module' => 'Plan'
            ]);
        }
        foreach ($dealsPermissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'module' => 'Deal'
            ]);
        }
        foreach ($rolePermissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'module' => 'Role'
            ]);
        }
        foreach ($permissionPermissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'module' => 'Permission'
            ]);
        }
        foreach ($sidebarPermissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'module' => 'Sidebar Permission'
            ]);
        }

        // End Permissions

        // Create Roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $managerRole = Role::firstOrCreate(['name' => 'manager']);
        $editorRole = Role::firstOrCreate(['name' => 'user']);

        // Assign Permissions to Roles
        $adminRole->syncPermissions(Permission::all());
        $managerRole->syncPermissions(Permission::all());
        $editorRole->syncPermissions([
            'customers.index',
            'customers.create',
            'customers.store',

        ]);

        // Assign role to a user (for testing)
        $user = User::find(1);
        if ($user) {
            $user->assignRole('admin');
        }
    }
}
