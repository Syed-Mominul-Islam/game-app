<?php
namespace App\Http\Controllers;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RolePermissionController extends Controller
{
    public function create()
    {
        $roles = Role::all();
        $permissions = Permission::all()->groupBy('group_name'); // or however you group them
        
        return view('role-permissions.form', compact('roles', 'permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
            'permissions' => 'sometimes|array',
            'permissions.*' => 'exists:permissions,id'
        ]);

        try {
            DB::transaction(function () use ($request) {
                $role = Role::findOrFail($request->role_id);
                
                // Use syncPermissions for laravel-permission
                if ($request->has('permissions')) {
                    $permissions = Permission::whereIn('id', $request->permissions)->pluck('name');
                    $role->syncPermissions($permissions);
                } else {
                    $role->syncPermissions([]);
                }
            });

            return redirect()->back()->with('success', 'Permissions granted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to grant permissions: ' . $e->getMessage());
        }
    }

    public function edit($roleId)
    {
        $role = Role::with('permissions')->findOrFail($roleId);
        $roles = Role::all();
        $permissions = Permission::all()->groupBy('group_name'); // adjust grouping as needed
        
        return view('role-permissions.form', compact('role', 'roles', 'permissions'));
    }

    public function getRolePermissions($roleId)
    {
        $role = Role::with('permissions')->findOrFail($roleId);
        return response()->json($role->permissions->pluck('id'));
    }
}