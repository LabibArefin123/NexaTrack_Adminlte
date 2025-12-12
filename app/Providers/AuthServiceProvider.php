<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\SidebarPermission;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        // Add model-policy mappings if needed
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        // Group active sidebar permissions by view_name, eager load roles
        // $viewPermissions = SidebarPermission::with('roleModel')
        //     ->where('status', 'active')
        //     ->get()
        //     ->groupBy('view_name');

        // foreach ($viewPermissions as $viewName => $permissions) {
        //     // Extract allowed role names safely
        //     $roles = $permissions->map(fn($item) => optional($item->roleModel)->name)
        //         ->filter()
        //         ->unique()
        //         ->values()
        //         ->toArray();

        //     // Define gate dynamically for each view
        //     Gate::define("view-{$viewName}", function (User $user) use ($roles) {
        //         // Admin always has access
        //         if ($user->hasRole('admin')) {
        //             return true;
        //         }

        //         // Check if user has any of the allowed roles
        //         return $user->hasAnyRole($roles);
        //     });
        // }
    }
}
