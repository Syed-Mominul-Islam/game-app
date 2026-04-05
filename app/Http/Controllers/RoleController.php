<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use Spatie\Permission\Models\Role as PermissionRole;
use Spatie\Permission\Models\Permission;


class RoleController extends Controller
{
     public function index()
    {
        $roles = PermissionRole::all();
        return view('admin.roles.index', compact('roles'));
    }

    // Show form to create a new role
    public function create()
    {
        $permissions = Permission::all();
        return view('admin.roles.create', compact('permissions'));
    }

    // Store a newly created role
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name',
            'permissions' => 'array', // Permissions should be an array
        ]);



        $role = new PermissionRole();
        $role->name = $request->name;
        $role->save();

        // Assign selected permissions to the role
        // if ($request->permissions) {
        //     $role->syncPermissions($request->permissions);
        // }

        return redirect()->back()
                         ->with('success', 'Role created successfully');
    }

    // Show the role edit form
    public function edit($id)
    {
        $role = PermissionRole::find($id);
        $permissions = Permission::all();
        return view('admin.roles.edit', compact('role', 'permissions'));
    }

    // Update the role
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:roles,name,' . $id,
            'permissions' => 'array',
        ]);

        // $role = PermissionRole::find($id);
        // $role->update(['name' => $request->name]);

        $role = PermissionRole::find($id);
        $role->name = $request->name;
        $role->save();

        // Sync the selected permissions with the role
        if ($request->permissions) {
            $role->syncPermissions($request->permissions);
        }

        return redirect()->back()
                         ->with('success', 'Role updated successfully');
    }

    // Delete the role
    public function destroy($id)
    {
        $role = PermissionRole::find($id);
        $role->delete();

        return redirect()->back()
                         ->with('success', 'Role deleted successfully');
    }
}
