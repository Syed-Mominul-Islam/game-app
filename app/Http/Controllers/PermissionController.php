<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
     public function index()
    {
        // Retrieve all permissions from the database
        $permissions = Permission::all();
        
        return view('admin.permissions.index', compact('permissions'));
    }


    public function create()
    {
        return view('admin.permissions.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:permissions,name|max:255',
            'guard_name' => 'required|max:255',
        ]);

        // Create new permission
        Permission::create([
            'name' => $request->name,
            'guard_name' => $request->guard_name,
        ]);

        return redirect()->route('permissions.index')->with('success', 'Permission created successfully');
    }


    public function edit($id)
    {
        // Find permission by ID
        $permission = Permission::findOrFail($id);
        return view('admin.permissions.edit', compact('permission'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:255|unique:permissions,name,' . $id,
            'guard_name' => 'required|max:255',
        ]);

        // Find permission by ID and update
        $permission = Permission::findOrFail($id);
        $permission->update([
            'name' => $request->name,
            'guard_name' => $request->guard_name,
        ]);

        return redirect()->route('permissions.index')->with('success', 'Permission updated successfully');
    }


    public function destroy($id)
    {
        // Find permission by ID and delete
        $permission = Permission::findOrFail($id);
        $permission->delete();

        return redirect()->route('permissions.index')->with('success', 'Permission deleted successfully');
    }


    public function bulkDelete(Request $request)
    {
        $request->validate([
            'permission_ids' => 'required|array|min:1',
            'permission_ids.*' => 'exists:permissions,id',
        ]);

        // Delete the selected permissions
        Permission::destroy($request->permission_ids);

        return redirect()->route('permissions.index')->with('success', 'Selected permissions deleted successfully');
    }


    public function bulkEdit(Request $request)
    {
        $request->validate([
            'permission_ids' => 'required|array|min:1',
            'guard_name' => 'required|string|max:255',
        ]);

        // Get the selected permission IDs
        $permissionIds = $request->permission_ids;
        $guardName = $request->guard_name;

        // Update the guard name for selected permissions
        Permission::whereIn('id', $permissionIds)->update(['guard_name' => $guardName]);

        return redirect()->route('permissions.index')->with('success', 'Selected permissions updated successfully');
    }


    public function bulkCreate(Request $request)
    {
        
//dd($request->all());
        $request->validate([
            'permission_names' => 'required|string',
            'guard_name' => 'required|string|max:255',
        ]);



        // Get permission names from textarea, split by line breaks
        $permissionNames = explode(PHP_EOL, $request->permission_names);

        // Trim any extra spaces and filter empty values
        $permissionNames = array_filter(array_map('trim', $permissionNames));

        // Create the permissions
        foreach ($permissionNames as $permissionName) {
            Permission::create([
                'name' => $permissionName,
                'guard_name' => $request->guard_name,
            ]);
        }

        return redirect()->route('permissions.index')->with('success', 'Permissions created successfully');
    }


}
