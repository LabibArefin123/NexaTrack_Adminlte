<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SidebarPermission;
use Spatie\Permission\Models\Role;

class SidebarPermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::all();

        // Eager load the correct relationship
        $viewPermissions = SidebarPermission::with('roleModel')->get();

        // Defined list of possible views
        $viewList = [
            'customer_menu' => ['admin', 'manager'],
            'deal_menu'     => ['admin', 'manager'],
            'setting_menu'  => ['admin', 'manager'],
        ];

        return view('user_management.sidebar_permission.index', compact('roles', 'viewPermissions', 'viewList'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'role'      => 'required|exists:roles,id',
            'view_name' => 'required|string',
            'status'    => 'required|in:active,inactive',
        ]);

        SidebarPermission::updateOrCreate(
            ['role' => $request->role, 'view_name' => $request->view_name],
            ['status' => $request->status]
        );

        return back()->with('success', 'View access updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $permission = SidebarPermission::findOrFail($id);
        $permission->delete();

        return back()->with('success', 'Permission deleted successfully.');
    }
}
